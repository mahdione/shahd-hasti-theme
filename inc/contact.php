<?php
/**
 * Contact form storage and handling.
 *
 * @package Shahd_Kooh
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
 * Subject choices.
 *
 * @return array<string,string>
 */
function shahd_contact_subjects() {
	return array(
		'product'  => 'پرسش دربارهٔ عسل‌ها',
		'journal'  => 'بلاگ و مطالب',
		'feedback' => 'پیشنهاد و بازخورد',
		'other'    => 'موضوع دیگر',
	);
}

/**
 * Store the message and optionally email the shop owner.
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

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_key( wp_unslash( $_POST['subject'] ) ) : 'other';
	$body    = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$subjects = shahd_contact_subjects();
	$subject  = isset( $subjects[ $subject ] ) ? $subject : 'other';

	if ( ! $email || ! is_email( $email ) || mb_strlen( $body ) < 5 ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) . '#contact-form' );
		exit;
	}

	$title = sprintf( '%s — %s', $subjects[ $subject ], $name ? $name : $email );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'shahd_message',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $body,
		),
		true
	);

	if ( ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_shahd_name', $name );
		update_post_meta( $post_id, '_shahd_email', $email );
		update_post_meta( $post_id, '_shahd_subject', $subject );
		update_post_meta( $post_id, '_shahd_message', $body );
	}

	$mail_body = sprintf(
		"پیام تازه از سایت شهد هستی\n\nنام: %s\nایمیل: %s\nموضوع: %s\n\n%s\n",
		$name ? $name : '—',
		$email,
		$subjects[ $subject ],
		$body
	);
	$headers = array( 'Reply-To: ' . ( $name ? $name : '' ) . ' <' . $email . '>' );
	wp_mail( get_option( 'admin_email' ), 'پیام تازه از فرم تماس شهد هستی', $mail_body, $headers );

	wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) . '#contact-form' );
	exit;
}
add_action( 'admin_post_shahd_contact', 'shahd_handle_contact_form' );
add_action( 'admin_post_nopriv_shahd_contact', 'shahd_handle_contact_form' );

/**
 * Admin columns for messages.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function shahd_message_columns( $columns ) {
	return array(
		'cb'           => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'        => 'موضوع',
		'shahd_email'  => 'ایمیل',
		'shahd_text'   => 'متن پیام',
		'date'         => 'تاریخ',
	);
}
add_filter( 'manage_shahd_message_posts_columns', 'shahd_message_columns' );

/**
 * Render admin columns.
 *
 * @param string $column Column key.
 * @param int    $post_id Post ID.
 */
function shahd_message_column_content( $column, $post_id ) {
	if ( 'shahd_email' === $column ) {
		$email = get_post_meta( $post_id, '_shahd_email', true );
		printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $email ) );
	}
	if ( 'shahd_text' === $column ) {
		$text = get_post_meta( $post_id, '_shahd_message', true );
		echo esc_html( wp_html_excerpt( $text, 90, '…' ) );
	}
}
add_action( 'manage_shahd_message_posts_custom_column', 'shahd_message_column_content', 10, 2 );
