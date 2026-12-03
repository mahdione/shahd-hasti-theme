<?php
/**
 * Contact form, message storage, read state and admin management.
 *
 * @package Shahd_Hasti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the private contact-message post type.
 */
function shahd_register_message_type() {
	register_post_type(
		'shahd_message',
		array(
			'labels'          => array(
				'name'          => 'پیام‌های تماس',
				'singular_name' => 'پیام تماس',
				'menu_name'     => 'پیام‌های تماس',
				'edit_item'     => 'مشاهدهٔ پیام تماس',
				'search_items'  => 'جست‌وجوی پیام‌ها',
				'not_found'     => 'پیامی پیدا نشد.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'shahd_register_message_type' );

/**
 * Convert Persian/Arabic digits to Latin digits.
 *
 * @param string $text Text.
 * @return string
 */
function shahd_contact_latin_digits( $text ) {
	return strtr(
		(string) $text,
		array(
			'۰' => '0',
			'۱' => '1',
			'۲' => '2',
			'۳' => '3',
			'۴' => '4',
			'۵' => '5',
			'۶' => '6',
			'۷' => '7',
			'۸' => '8',
			'۹' => '9',
			'٠' => '0',
			'١' => '1',
			'٢' => '2',
			'٣' => '3',
			'٤' => '4',
			'٥' => '5',
			'٦' => '6',
			'٧' => '7',
			'٨' => '8',
			'٩' => '9',
		)
	);
}

/**
 * Normalise a phone number for storage and tel links.
 *
 * @param string $phone Raw phone.
 * @return string
 */
function shahd_contact_normalize_phone( $phone ) {
	$phone = shahd_contact_latin_digits( $phone );
	$phone = preg_replace( '/[^0-9+]/', '', $phone );
	if ( substr_count( $phone, '+' ) > 1 ) {
		$phone = str_replace( '+', '', $phone );
	}
	return $phone;
}

/**
 * Is a message unread? Missing meta is treated as unread for old messages.
 *
 * @param int $post_id Message ID.
 * @return bool
 */
function shahd_contact_is_unread( $post_id ) {
	$read = get_post_meta( $post_id, '_shahd_read', true );
	return ( '' === $read || '0' === (string) $read );
}

/**
 * Number of unread messages.
 *
 * @return int
 */
function shahd_contact_unread_count() {
	static $count = null;
	if ( null !== $count ) {
		return $count;
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'shahd_message',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_shahd_read',
					'value'   => '1',
					'compare' => '!=',
				),
				array(
					'key'     => '_shahd_read',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	$count = is_array( $query->posts ) ? count( $query->posts ) : 0;
	return $count;
}

/**
 * Sender name for a message (new and legacy fields).
 *
 * @param int $post_id Message ID.
 * @return string
 */
function shahd_contact_sender_name( $post_id ) {
	$first = get_post_meta( $post_id, '_shahd_first_name', true );
	$last  = get_post_meta( $post_id, '_shahd_last_name', true );
	$name  = trim( $first . ' ' . $last );

	if ( ! $name ) {
		$name = get_post_meta( $post_id, '_shahd_name', true );
	}
	if ( ! $name ) {
		$name = get_the_title( $post_id );
	}

	return $name;
}

/**
 * Phone number for a message.
 *
 * @param int $post_id Message ID.
 * @return string
 */
function shahd_contact_phone( $post_id ) {
	$phone = get_post_meta( $post_id, '_shahd_phone', true );
	if ( ! $phone ) {
		$phone = get_post_meta( $post_id, '_shahd_phone_input', true );
	}
	return $phone;
}

/**
 * Client IP from the direct connection.
 *
 * @return string
 */
function shahd_contact_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
}

/**
 * Forwarded IP header, when present.
 *
 * @return string
 */
function shahd_contact_forwarded_for() {
	$value = '';
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$value = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
	} elseif ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
		$value = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
	}

	return mb_substr( $value, 0, 500 );
}

/**
 * Handle the contact form.
 */
function shahd_handle_contact_form() {
	$fallback = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : $fallback;
	$redirect = wp_validate_redirect( $redirect, $fallback );

	if ( ! isset( $_POST['shahd_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['shahd_contact_nonce'] ) ), 'shahd_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) . '#contact-form' );
		exit;
	}

	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) . '#contact-form' );
		exit;
	}

	$first_name = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last_name  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$phone_raw  = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$phone      = shahd_contact_normalize_phone( $phone_raw );
	$message    = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$digits = preg_replace( '/\D+/', '', $phone );
	if ( ! $first_name || ! $last_name || ! $phone || strlen( $digits ) < 7 || mb_strlen( $message ) < 5 ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) . '#contact-form' );
		exit;
	}

	$first_name = mb_substr( $first_name, 0, 80 );
	$last_name  = mb_substr( $last_name, 0, 80 );
	$message    = mb_substr( $message, 0, 3000 );
	$title      = trim( $first_name . ' ' . $last_name );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'shahd_message',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $message,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) . '#contact-form' );
		exit;
	}

	$referer   = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '';
	$page_url  = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : $referer;
	$user_id   = get_current_user_id();
	$meta_data = array(
		'_shahd_first_name'   => $first_name,
		'_shahd_last_name'    => $last_name,
		'_shahd_phone'        => $phone,
		'_shahd_phone_input'  => mb_substr( $phone_raw, 0, 30 ),
		'_shahd_message'      => $message,
		'_shahd_read'         => 0,
		'_shahd_ip'           => shahd_contact_ip(),
		'_shahd_forwarded_for' => shahd_contact_forwarded_for(),
		'_shahd_user_agent'   => isset( $_SERVER['HTTP_USER_AGENT'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 500 ) : '',
		'_shahd_referer'      => $referer,
		'_shahd_page_url'     => $page_url,
		'_shahd_request_uri'  => isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '',
		'_shahd_accept_language' => isset( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ), 0, 200 ) : '',
		'_shahd_user_id'      => (int) $user_id,
		'_shahd_submitted_at' => time(),
	);
	foreach ( $meta_data as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	$mail_body = sprintf(
		"پیام تازه از فرم تماس شهد هستی\n\nنام: %s %s\nشماره تماس: %s\nIP: %s\nصفحه: %s\nزمان: %s\n\n%s\n\nمشاهده در پیشخوان: %s\n",
		$first_name,
		$last_name,
		$phone,
		shahd_contact_ip() ? shahd_contact_ip() : '—',
		$page_url ? $page_url : '—',
		wp_date( 'Y/m/d H:i' ),
		$message,
		admin_url( 'post.php?post=' . $post_id . '&action=edit' )
	);
	wp_mail(
		get_option( 'admin_email' ),
		'پیام تازه از فرم تماس شهد هستی',
		$mail_body,
		array( 'Content-Type: text/plain; charset=UTF-8' )
	);

	wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) . '#contact-form' );
	exit;
}
add_action( 'admin_post_shahd_contact', 'shahd_handle_contact_form' );
add_action( 'admin_post_nopriv_shahd_contact', 'shahd_handle_contact_form' );

/**
 * Mark a message as read when its edit screen is opened.
 */
function shahd_message_mark_read_on_view() {
	if ( empty( $_GET['post'] ) ) {
		return;
	}
	$post_id = absint( $_GET['post'] );
	if ( ! $post_id || 'shahd_message' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_shahd_read', 1 );
}
add_action( 'load-post.php', 'shahd_message_mark_read_on_view' );

/**
 * Admin columns.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function shahd_message_columns( $columns ) {
	return array(
		'cb'           => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'        => 'فرستنده',
		'shahd_phone'  => 'شماره تماس',
		'shahd_status' => 'وضعیت',
		'shahd_ip'     => 'IP',
		'date'         => 'تاریخ',
	);
}
add_filter( 'manage_shahd_message_posts_columns', 'shahd_message_columns' );

/**
 * Render admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Message ID.
 */
function shahd_message_column_content( $column, $post_id ) {
	if ( 'shahd_phone' === $column ) {
		$phone = shahd_contact_phone( $post_id );
		if ( $phone ) {
			printf( '<a href="tel:%1$s" dir="ltr">%2$s</a>', esc_attr( $phone ), esc_html( $phone ) );
		} else {
			echo '—';
		}
	}

	if ( 'shahd_status' === $column ) {
		if ( shahd_contact_is_unread( $post_id ) ) {
			echo '<span class="shahd-msg-badge is-unread">نخوانده</span>';
		} else {
			echo '<span class="shahd-msg-badge is-read">خوانده‌شده</span>';
		}
	}

	if ( 'shahd_ip' === $column ) {
		$ip = get_post_meta( $post_id, '_shahd_ip', true );
		echo $ip ? '<code dir="ltr">' . esc_html( $ip ) . '</code>' : '—';
	}
}
add_action( 'manage_shahd_message_posts_custom_column', 'shahd_message_column_content', 10, 2 );

/**
 * Views/filters for read and unread messages.
 *
 * @param array<string,string> $views Existing views.
 * @return array<string,string>
 */
function shahd_message_views( $views ) {
	$total  = (int) wp_count_posts( 'shahd_message' )->publish;
	$unread = shahd_contact_unread_count();
	$read   = max( 0, $total - $unread );
	$status = isset( $_GET['shahd_status'] ) ? sanitize_key( wp_unslash( $_GET['shahd_status'] ) ) : '';

	$views['shahd_unread'] = sprintf(
		'<a href="%s"%s>نخوانده <span class="count">(%s)</span></a>',
		esc_url( admin_url( 'edit.php?post_type=shahd_message&shahd_status=unread' ) ),
		'unread' === $status ? ' class="current"' : '',
		number_format_i18n( $unread )
	);

	$views['shahd_read'] = sprintf(
		'<a href="%s"%s>خوانده‌شده <span class="count">(%s)</span></a>',
		esc_url( admin_url( 'edit.php?post_type=shahd_message&shahd_status=read' ) ),
		'read' === $status ? ' class="current"' : '',
		number_format_i18n( $read )
	);

	return $views;
}
add_filter( 'views_edit-shahd_message', 'shahd_message_views' );

/**
 * Filter the message list by read state.
 *
 * @param WP_Query $query Query.
 */
function shahd_message_filter_query( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( 'shahd_message' !== $query->get( 'post_type' ) ) {
		return;
	}

	$status = isset( $_GET['shahd_status'] ) ? sanitize_key( wp_unslash( $_GET['shahd_status'] ) ) : '';
	if ( 'unread' === $status ) {
		$query->set(
			'meta_query',
			array(
				'relation' => 'OR',
				array(
					'key'     => '_shahd_read',
					'value'   => '1',
					'compare' => '!=',
				),
				array(
					'key'     => '_shahd_read',
					'compare' => 'NOT EXISTS',
				),
			)
		);
	} elseif ( 'read' === $status ) {
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => '_shahd_read',
					'value'   => '1',
					'compare' => '=',
				),
			)
		);
	}
}
add_action( 'pre_get_posts', 'shahd_message_filter_query' );

/**
 * Bulk actions for read state.
 *
 * @param array<string,string> $actions Actions.
 * @return array<string,string>
 */
function shahd_message_bulk_actions( $actions ) {
	$actions['shahd_mark_read']   = 'علامت‌گذاری خوانده‌شده';
	$actions['shahd_mark_unread'] = 'علامت‌گذاری خوانده‌نشده';
	return $actions;
}
add_filter( 'bulk_actions-edit-shahd_message', 'shahd_message_bulk_actions' );

/**
 * Handle read-state bulk actions.
 *
 * @param string $redirect Redirect URL.
 * @param string $action   Action.
 * @param int[]  $post_ids Message IDs.
 * @return string
 */
function shahd_message_handle_bulk_actions( $redirect, $action, $post_ids ) {
	if ( ! in_array( $action, array( 'shahd_mark_read', 'shahd_mark_unread' ), true ) ) {
		return $redirect;
	}
	if ( ! current_user_can( 'edit_posts' ) ) {
		return $redirect;
	}

	$read = 'shahd_mark_read' === $action ? 1 : 0;
	foreach ( $post_ids as $post_id ) {
		if ( 'shahd_message' === get_post_type( $post_id ) ) {
			update_post_meta( $post_id, '_shahd_read', $read );
		}
	}

	return add_query_arg(
		array(
			'shahd_bulk'  => $read ? 'read' : 'unread',
			'shahd_count' => count( $post_ids ),
		),
		$redirect
	);
}
add_filter( 'handle_bulk_actions-edit-shahd_message', 'shahd_message_handle_bulk_actions', 10, 3 );

/**
 * Bulk action admin notice.
 */
function shahd_message_bulk_notice() {
	if ( empty( $_GET['shahd_bulk'] ) || empty( $_GET['shahd_count'] ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'edit-shahd_message' !== $screen->id ) {
		return;
	}
	$count = absint( $_GET['shahd_count'] );
	$read  = 'read' === sanitize_key( wp_unslash( $_GET['shahd_bulk'] ) );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
		esc_html(
			sprintf(
				'%s پیام %s شد.',
				number_format_i18n( $count ),
				$read ? 'خوانده' : 'نخوانده'
			)
		)
	);
}
add_action( 'admin_notices', 'shahd_message_bulk_notice' );

/**
 * URL for toggling read state.
 *
 * @param int $post_id Message ID.
 * @param int $read    Target state.
 * @return string
 */
function shahd_message_toggle_url( $post_id, $read ) {
	return wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'shahd_message_toggle_read',
				'post'   => $post_id,
				'read'   => $read ? 1 : 0,
			),
			admin_url( 'admin-post.php' )
		),
		'shahd_toggle_read_' . $post_id
	);
}

/**
 * Row actions to mark a message read or unread.
 *
 * @param array<string,string> $actions Row actions.
 * @param WP_Post              $post    Post.
 * @return array<string,string>
 */
function shahd_message_row_actions( $actions, $post ) {
	if ( 'shahd_message' !== $post->post_type ) {
		return $actions;
	}
	$is_read = ! shahd_contact_is_unread( $post->ID );
	$actions['shahd_read'] = sprintf(
		'<a href="%s">%s</a>',
		esc_url( shahd_message_toggle_url( $post->ID, $is_read ? 0 : 1 ) ),
		$is_read ? 'نخوانده' : 'خوانده‌شده'
	);
	return $actions;
}
add_filter( 'post_row_actions', 'shahd_message_row_actions', 10, 2 );

/**
 * Handle the read/unread toggle link.
 */
function shahd_message_handle_toggle_read() {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	if ( ! $post_id || 'shahd_message' !== get_post_type( $post_id ) ) {
		wp_die( 'پیام معتبر نیست.' );
	}
	check_admin_referer( 'shahd_toggle_read_' . $post_id );

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}

	$read = isset( $_GET['read'] ) ? absint( $_GET['read'] ) : 0;
	update_post_meta( $post_id, '_shahd_read', $read ? 1 : 0 );

	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = admin_url( 'edit.php?post_type=shahd_message' );
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_shahd_message_toggle_read', 'shahd_message_handle_toggle_read' );

/**
 * Add the message details meta box.
 */
function shahd_message_add_meta_box() {
	add_meta_box(
		'shahd_message_details',
		'جزئیات پیام',
		'shahd_message_details_box',
		'shahd_message',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'shahd_message_add_meta_box' );

/**
 * Render the message details meta box.
 *
 * @param WP_Post $post Post.
 */
function shahd_message_details_box( $post ) {
	$message   = get_post_meta( $post->ID, '_shahd_message', true );
	$first     = get_post_meta( $post->ID, '_shahd_first_name', true );
	$last      = get_post_meta( $post->ID, '_shahd_last_name', true );
	$phone     = shahd_contact_phone( $post->ID );
	$email     = get_post_meta( $post->ID, '_shahd_email', true );
	$unread    = shahd_contact_is_unread( $post->ID );
	$ip        = get_post_meta( $post->ID, '_shahd_ip', true );
	$forwarded = get_post_meta( $post->ID, '_shahd_forwarded_for', true );
	$agent     = get_post_meta( $post->ID, '_shahd_user_agent', true );
	$referer   = get_post_meta( $post->ID, '_shahd_referer', true );
	$page_url  = get_post_meta( $post->ID, '_shahd_page_url', true );
	$request   = get_post_meta( $post->ID, '_shahd_request_uri', true );
	$language  = get_post_meta( $post->ID, '_shahd_accept_language', true );
	$user_id   = (int) get_post_meta( $post->ID, '_shahd_user_id', true );
	$submitted = (int) get_post_meta( $post->ID, '_shahd_submitted_at', true );
	?>
	<div class="shahd-msg-detail">
		<div class="shahd-msg-statusline">
			<span class="shahd-msg-badge <?php echo $unread ? 'is-unread' : 'is-read'; ?>">
				<?php echo $unread ? 'نخوانده' : 'خوانده‌شده'; ?>
			</span>
			<a class="button button-small" href="<?php echo esc_url( shahd_message_toggle_url( $post->ID, $unread ? 1 : 0 ) ); ?>">
				<?php echo $unread ? 'علامت‌گذاری به‌عنوان خوانده‌شده' : 'علامت‌گذاری به‌عنوان خوانده‌نشده'; ?>
			</a>
		</div>

		<div class="shahd-msg-message"><?php echo nl2br( esc_html( $message ) ); ?></div>

		<dl class="shahd-msg-grid">
			<div><dt>نام</dt><dd><?php echo esc_html( $first ? $first : '—' ); ?></dd></div>
			<div><dt>نام خانوادگی</dt><dd><?php echo esc_html( $last ? $last : '—' ); ?></dd></div>
			<div><dt>شماره تماس</dt><dd><?php echo $phone ? '<a href="' . esc_url( 'tel:' . $phone ) . '" dir="ltr">' . esc_html( $phone ) . '</a>' : '—'; ?></dd></div>
			<div><dt>ایمیل (نسخهٔ قبلی)</dt><dd><?php echo $email ? esc_html( $email ) : '—'; ?></dd></div>
			<div><dt>تاریخ ارسال</dt><dd><?php echo $submitted ? esc_html( wp_date( 'Y/m/d H:i', $submitted ) ) : esc_html( get_the_date( 'Y/m/d H:i', $post ) ); ?></dd></div>
			<div><dt>کاربر سایت</dt><dd><?php echo $user_id ? esc_html( get_the_author_meta( 'display_name', $user_id ) ) : 'مهمان'; ?></dd></div>
		</dl>

		<h3>متادیتای درخواست</h3>
		<dl class="shahd-msg-grid shahd-msg-meta">
			<div><dt>IP مستقیم</dt><dd><code dir="ltr"><?php echo $ip ? esc_html( $ip ) : '—'; ?></code></dd></div>
			<div><dt>X-Forwarded-For / Cloudflare</dt><dd><code dir="ltr"><?php echo $forwarded ? esc_html( $forwarded ) : '—'; ?></code></dd></div>
			<div><dt>مرورگر / دستگاه</dt><dd><?php echo $agent ? esc_html( $agent ) : '—'; ?></dd></div>
			<div><dt>زبان مرورگر</dt><dd><?php echo $language ? esc_html( $language ) : '—'; ?></dd></div>
			<div><dt>صفحهٔ فرم</dt><dd><?php echo $page_url ? '<a href="' . esc_url( $page_url ) . '" target="_blank" rel="noopener noreferrer" dir="ltr">' . esc_html( $page_url ) . '</a>' : '—'; ?></dd></div>
			<div><dt>ارجاع‌دهنده</dt><dd><?php echo $referer ? '<a href="' . esc_url( $referer ) . '" target="_blank" rel="noopener noreferrer" dir="ltr">' . esc_html( $referer ) . '</a>' : '—'; ?></dd></div>
			<div><dt>درخواست</dt><dd><code dir="ltr"><?php echo $request ? esc_html( $request ) : '—'; ?></code></dd></div>
			<div><dt>شناسهٔ پیام</dt><dd><code dir="ltr"><?php echo esc_html( (string) $post->ID ); ?></code></dd></div>
		</dl>
	</div>
	<?php
}

/**
 * Add an unread counter to the admin bar.
 *
 * @param WP_Admin_Bar $admin_bar Admin bar.
 */
function shahd_messages_admin_bar( $admin_bar ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$count = shahd_contact_unread_count();
	$title = '<span class="ab-icon dashicons dashicons-email-alt"></span><span class="ab-label">پیام‌ها</span>';
	if ( $count ) {
		$title .= '<span class="shahd-adminbar-unread">' . esc_html( number_format_i18n( $count ) ) . '</span>';
	}

	$admin_bar->add_node(
		array(
			'id'    => 'shahd-messages',
			'title' => $title,
			'href'  => admin_url( 'edit.php?post_type=shahd_message&shahd_status=unread' ),
			'meta'  => array(
				'title' => $count ? sprintf( '%s پیام خوانده‌نشده', number_format_i18n( $count ) ) : 'پیام‌های تماس',
			),
		)
	);
}
add_action( 'admin_bar_menu', 'shahd_messages_admin_bar', 90 );

/**
 * Load admin message styles on admin screens and with the front-end admin bar.
 */
function shahd_messages_admin_styles() {
	$file = SHAHD_DIR . '/assets/css/admin-messages.css';
	wp_enqueue_style(
		'shahd-admin-messages',
		SHAHD_URI . '/assets/css/admin-messages.css',
		array(),
		file_exists( $file ) ? filemtime( $file ) : SHAHD_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'shahd_messages_admin_styles' );

/**
 * Load message styles for the admin bar on the front end.
 */
function shahd_messages_front_styles() {
	if ( ! is_admin_bar_showing() ) {
		return;
	}
	shahd_messages_admin_styles();
}
add_action( 'wp_enqueue_scripts', 'shahd_messages_front_styles' );
