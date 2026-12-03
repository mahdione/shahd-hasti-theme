<?php
/**
 * WooCommerce integration for Shahd Hasti.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove WooCommerce's default styling; the theme owns the design.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Small Persian fixes for strings missing from the WooCommerce pack.
 *
 * @param string $translated Translation.
 * @param string $text       Source text.
 * @param string $domain     Text domain.
 * @return string
 */
function shahd_woo_strings( $translated, $text, $domain ) {
	if ( 'woocommerce' !== $domain ) {
		return $translated;
	}
	$map = array(
		'Shipment'              => 'ارسال',
		'Shipping'              => 'ارسال',
		'Subtotal'              => 'جمع جزء',
		'Total'                 => 'مجموع',
		'Quantity'              => 'تعداد',
		'Price'                 => 'قیمت',
		'Product'               => 'محصول',
		'Cart totals'           => 'جمع سبد خرید',
		'Calculate shipping'    => 'محاسبهٔ ارسال',
		'Update cart'           => 'به‌روزرسانی سبد',
		'Proceed to checkout'   => 'تکمیل سفارش',
		'Place order'           => 'ثبت سفارش',
		'Your cart is currently empty.' => 'سبد خرید شما در حال حاضر خالی است.',
	);
	return isset( $map[ $text ] ) ? $map[ $text ] : $translated;
}
add_filter( 'gettext', 'shahd_woo_strings', 20, 3 );

/**
 * Persian label for the shipping package row.
 *
 * @return string
 */
function shahd_shipping_package_name() {
	return 'ارسال';
}
add_filter( 'woocommerce_shipping_package_name', 'shahd_shipping_package_name', 20 );

/**
 * Is WooCommerce available?
 *
 * @return bool
 */
function shahd_woo_active() {
	return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
}

/**
 * Number of items in the cart, in Persian digits.
 *
 * @return string
 */
function shahd_cart_count() {
	$count = ( shahd_woo_active() && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	return shahd_fa_digits( $count );
}

/**
 * Human readable product attributes.
 *
 * @param WC_Product $product Product.
 * @return array<string,string>
 */
function shahd_get_product_specs( $product ) {
	$specs = array();
	if ( ! $product instanceof WC_Product ) {
		return $specs;
	}
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}
		$label = wc_attribute_label( $attribute->get_name() );
		if ( $attribute->is_taxonomy() ) {
			$values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
		} else {
			$values = $attribute->get_options();
		}
		if ( ! $values ) {
			continue;
		}
		$specs[ $label ] = implode( '، ', array_map( 'wp_strip_all_tags', $values ) );
	}
	return $specs;
}

/**
 * One product attribute value.
 *
 * @param WC_Product $product Product.
 * @param string     $label Attribute label.
 * @return string
 */
function shahd_product_spec( $product, $label ) {
	$specs = shahd_get_product_specs( $product );
	return isset( $specs[ $label ] ) ? $specs[ $label ] : '';
}

/**
 * Colour family class used by the cards.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function shahd_card_family( $product ) {
	$slug = $product->get_slug();
	if ( false !== strpos( $slug, 'thyme' ) || false !== strpos( $slug, 'avishan' ) ) {
		return 'thyme';
	}
	if ( false !== strpos( $slug, 'astragalus' ) || false !== strpos( $slug, 'gon' ) ) {
		return 'astragalus';
	}
	return 'wild';
}

/**
 * Add-to-cart control used on cards.
 *
 * @param WC_Product $product Product.
 * @param string     $label Button label.
 * @return string
 */
function shahd_add_to_cart_button( $product, $label = 'افزودن به سبد' ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}
	if ( ! $product->is_in_stock() ) {
		return '<span class="add out">ناموجود</span>';
	}
	if ( ! $product->is_type( 'simple' ) ) {
		return '<a class="add" href="' . esc_url( $product->get_permalink() ) . '">' . esc_html__( 'انتخاب گزینه‌ها', 'shahd-hasti-theme' ) . '</a>';
	}
	$aria = sprintf( 'افزودن %s به سبد خرید', $product->get_name() );
	return sprintf(
		'<a href="%1$s" class="add" data-add="%2$d" aria-label="%3$s" rel="nofollow"><svg aria-hidden="true"><use href="#bag"/></svg>%4$s</a>',
		esc_url( $product->add_to_cart_url() ),
		$product->get_id(),
		esc_attr( $aria ),
		esc_html( $label )
	);
}

/**
 * Output a product card.
 *
 * @param WC_Product $product Product.
 * @param string     $tag     Wrapper tag (article or li).
 * @param string     $extra   Extra wrapper classes.
 */
function shahd_product_card( $product, $tag = 'article', $extra = '' ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$specs = shahd_get_product_specs( $product );
	$line  = array();
	foreach ( array( 'طعم و رایحه', 'وزن خالص' ) as $key ) {
		if ( ! empty( $specs[ $key ] ) ) {
			$line[] = $specs[ $key ];
		}
	}
	if ( ! $line && $product->get_short_description() ) {
		$line[] = wp_strip_all_tags( $product->get_short_description() );
	}
	$classes = 'card ' . shahd_card_family( $product );
	if ( $extra ) {
		$classes .= ' ' . $extra;
	}
	$image_id = $product->get_image_id();
	?>
	<<?php echo tag_escape( $tag ); ?> class="<?php echo esc_attr( $classes ); ?>">
		<a class="product-link" href="<?php echo esc_url( $product->get_permalink() ); ?>">
			<div class="card-image">
				<?php
				if ( $image_id ) {
					echo wp_get_attachment_image(
						$image_id,
						'shahd-card',
						false,
						array(
							'loading' => 'lazy',
							'alt'     => '',
							'sizes'   => '(max-width: 620px) 90vw, (max-width: 1180px) 30vw, 28vw',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo '<img src="' . esc_url( shahd_asset( 'img/stage-3.webp' ) ) . '" alt="" loading="lazy">';
				}
				?>
			</div>
			<h3><?php echo esc_html( $product->get_name() ); ?></h3>
		</a>
		<p><?php echo esc_html( implode( ' · ', $line ) ); ?></p>
		<div class="card-line">
			<strong><?php echo wp_kses_post( $product->get_price_html() ); ?></strong>
			<?php echo shahd_add_to_cart_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</<?php echo tag_escape( $tag ); ?>>
	<?php
}

/**
 * Related products for the single product page.
 *
 * @param WC_Product $product Product.
 * @param int        $limit Number of products.
 * @return WC_Product[]
 */
function shahd_related_products( $product, $limit = 2 ) {
	$ids = wc_get_related_products( $product->get_id(), $limit );
	if ( ! $ids ) {
		$ids = wc_get_products(
			array(
				'limit'   => $limit + 1,
				'exclude' => array( $product->get_id() ),
				'return'  => 'ids',
				'orderby' => 'menu_order',
				'order'   => 'ASC',
			)
		);
	}
	$related = array();
	foreach ( $ids as $id ) {
		$item = wc_get_product( $id );
		if ( $item && $item->is_visible() ) {
			$related[] = $item;
		}
		if ( count( $related ) >= $limit ) {
			break;
		}
	}
	return $related;
}

/**
 * Mini cart panel markup.
 *
 * @return string
 */
function shahd_mini_cart_html() {
	if ( ! shahd_woo_active() ) {
		return '';
	}
	$cart  = WC()->cart;
	$items = $cart ? $cart->get_cart() : array();
	ob_start();
	?>
	<div class="cart-title"><h2>سبد خرید شما</h2><button type="button" class="close" aria-label="بستن سبد خرید">×</button></div>
	<div class="cart-items">
		<?php if ( empty( $items ) ) : ?>
			<p class="empty">سبد خرید شما خالی است.</p>
		<?php else : ?>
			<?php foreach ( $items as $key => $item ) : ?>
				<?php
				$product = isset( $item['data'] ) ? $item['data'] : wc_get_product( $item['product_id'] );
				if ( ! $product ) {
					continue;
				}
				$weight = shahd_product_spec( $product, 'وزن خالص' );
				?>
				<div class="cart-row">
					<div>
						<strong><?php echo esc_html( $product->get_name() ); ?></strong>
						<small><?php echo esc_html( $weight ? $weight . ' · ' : '' ); ?><?php echo wp_kses_post( wc_price( $product->get_price() ) ); ?></small>
						<button type="button" class="remove-item" data-cart-remove="<?php echo esc_attr( $key ); ?>">حذف</button>
					</div>
					<div class="qty">
						<button type="button" data-cart-change="<?php echo esc_attr( $key ); ?>" data-delta="1" aria-label="افزایش تعداد <?php echo esc_attr( $product->get_name() ); ?>">+</button>
						<span><?php echo esc_html( shahd_fa_digits( $item['quantity'] ) ); ?></span>
						<button type="button" data-cart-change="<?php echo esc_attr( $key ); ?>" data-delta="-1" aria-label="کاهش تعداد <?php echo esc_attr( $product->get_name() ); ?>">−</button>
					</div>
					<span class="cart-line-total"><?php echo wp_kses_post( $cart->get_product_subtotal( $product, $item['quantity'] ) ); ?></span>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<div class="cart-foot">
		<?php if ( empty( $items ) ) : ?>
			<a class="primary" href="<?php echo esc_url( shahd_shop_url() ); ?>">مشاهدهٔ عسل‌ها</a>
		<?php else : ?>
			<div class="total"><b>جمع اقلام</b><strong><?php echo wp_kses_post( wc_price( $cart->get_subtotal() ) ); ?></strong></div>
			<p>هزینهٔ ارسال در مرحلهٔ پرداخت محاسبه می‌شود. ارسال برای سفارش‌های بالای ۲ میلیون تومان رایگان است.</p>
			<a class="primary" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">تکمیل سفارش</a>
			<a class="textlink" href="<?php echo esc_url( wc_get_cart_url() ); ?>">مشاهدهٔ سبد خرید</a>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Shared AJAX payload.
 *
 * @param array|null $toast Optional toast data: type, name, quantity.
 * @return array
 */
function shahd_cart_payload( $toast = null ) {
	if ( WC()->cart ) {
		WC()->cart->calculate_totals();
	}
	return array(
		'count'    => WC()->cart ? WC()->cart->get_cart_contents_count() : 0,
		'count_fa' => shahd_cart_count(),
		'cart'     => shahd_mini_cart_html(),
		'toast'    => $toast,
	);
}

/**
 * Make sure the cart/session exists during AJAX requests.
 */
function shahd_boot_cart() {
	if ( ! shahd_woo_active() ) {
		wp_send_json_error( array( 'message' => 'فروشگاه در دسترس نیست.' ) );
	}
	if ( null === WC()->cart ) {
		wc_load_cart();
	}
	if ( WC()->session ) {
		WC()->session->set_customer_session_cookie( true );
	}
}

/**
 * AJAX: add a simple product to the cart.
 */
function shahd_ajax_add_to_cart() {
	check_ajax_referer( 'shahd_ajax', 'nonce' );
	shahd_boot_cart();

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity   = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
	$product    = wc_get_product( $product_id );

	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		wp_send_json_error( array( 'message' => 'این محصول در دسترس نیست.' ) );
	}
	if ( ! $product->is_type( 'simple' ) ) {
		wp_send_json_error( array( 'message' => 'لطفاً گزینه‌های محصول را انتخاب کنید.' ) );
	}

	$key = WC()->cart->add_to_cart( $product_id, $quantity );
	if ( ! $key ) {
		wp_send_json_error( array( 'message' => 'افزودن به سبد انجام نشد. دوباره تلاش کنید.' ) );
	}

	wp_send_json_success(
		shahd_cart_payload(
			array(
				'type'     => 'added',
				'name'     => $product->get_name(),
				'quantity' => $quantity,
			)
		)
	);
}
add_action( 'wp_ajax_shahd_add_to_cart', 'shahd_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_shahd_add_to_cart', 'shahd_ajax_add_to_cart' );

/**
 * AJAX: change quantity in the drawer.
 */
function shahd_ajax_update_cart() {
	check_ajax_referer( 'shahd_ajax', 'nonce' );
	shahd_boot_cart();

	$key   = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$delta = isset( $_POST['delta'] ) ? (int) $_POST['delta'] : 0;
	$items = WC()->cart->get_cart();

	if ( ! $key || ! isset( $items[ $key ] ) ) {
		wp_send_json_error( array( 'message' => 'این مورد در سبد نیست.' ) );
	}

	$current = (int) $items[ $key ]['quantity'];
	$target  = max( 0, $current + $delta );
	$product = $items[ $key ]['data'];
	$name    = $product ? $product->get_name() : 'محصول';
	$toast   = array(
		'type'     => 'updated',
		'name'     => $name,
		'quantity' => $current,
	);

	if ( 0 === $target ) {
		WC()->cart->remove_cart_item( $key );
		$toast = array(
			'type'     => 'removed',
			'name'     => $name,
			'quantity' => $current,
		);
	} else {
		$max = $product ? $product->get_max_purchase_quantity() : 0;
		if ( $max > 0 && $target > $max ) {
			$target = $max;
		}
		WC()->cart->set_quantity( $key, $target, true );
		$toast = array(
			'type'     => $target > $current ? 'increased' : ( $target < $current ? 'decreased' : 'updated' ),
			'name'     => $name,
			'quantity' => $target,
		);
	}

	wp_send_json_success( shahd_cart_payload( $toast ) );
}
add_action( 'wp_ajax_shahd_update_cart', 'shahd_ajax_update_cart' );
add_action( 'wp_ajax_nopriv_shahd_update_cart', 'shahd_ajax_update_cart' );

/**
 * AJAX: remove an item from the drawer.
 */
function shahd_ajax_remove_cart_item() {
	check_ajax_referer( 'shahd_ajax', 'nonce' );
	shahd_boot_cart();

	$key   = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$items = WC()->cart->get_cart();

	if ( ! $key || ! isset( $items[ $key ] ) ) {
		wp_send_json_error( array( 'message' => 'این مورد در سبد نیست.' ) );
	}

	$current = (int) $items[ $key ]['quantity'];
	$product = $items[ $key ]['data'];
	$name    = $product ? $product->get_name() : 'محصول';

	WC()->cart->remove_cart_item( $key );
	wp_send_json_success(
		shahd_cart_payload(
			array(
				'type'     => 'removed',
				'name'     => $name,
				'quantity' => $current,
			)
		)
	);
}
add_action( 'wp_ajax_shahd_remove_cart_item', 'shahd_ajax_remove_cart_item' );
add_action( 'wp_ajax_nopriv_shahd_remove_cart_item', 'shahd_ajax_remove_cart_item' );

/**
 * Keep the header badge fresh when WooCommerce reloads fragments.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function shahd_cart_fragments( $fragments ) {
	$fragments['#cart-count'] = '<em id="cart-count">' . esc_html( shahd_cart_count() ) . '</em>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'shahd_cart_fragments' );

/**
 * Render Woo notices without Woo's wrapper markup.
 */
function shahd_print_notices() {
	if ( function_exists( 'wc_print_notices' ) ) {
		echo '<div class="woocommerce-notices-wrapper">';
		wc_print_notices();
		echo '</div>';
	}
}

/**
 * Checkout progress steps.
 *
 * @param int $active Active step number.
 */
function shahd_checkout_steps_markup( $active = 1 ) {
	$steps = array(
		1 => array(
			'label' => 'سبد خرید',
			'url'   => wc_get_cart_url(),
		),
		2 => array(
			'label' => 'تکمیل سفارش',
			'url'   => wc_get_checkout_url(),
		),
		3 => array(
			'label' => 'تأیید سفارش',
			'url'   => '',
		),
	);

	echo '<ol class="shahd-steps" aria-label="مراحل خرید">';
	foreach ( $steps as $number => $step ) {
		$class = 'shahd-step';
		if ( $number === $active ) {
			$class .= ' is-active';
		} elseif ( $number < $active ) {
			$class .= ' is-done';
		}
		echo '<li class="' . esc_attr( $class ) . '">';
		echo '<span class="shahd-step-index">' . esc_html( shahd_fa_digits( $number ) ) . '</span>';
		if ( $step['url'] && $number !== $active ) {
			echo '<a href="' . esc_url( $step['url'] ) . '">' . esc_html( $step['label'] ) . '</a>';
		} else {
			echo '<span>' . esc_html( $step['label'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol>';
}

/**
 * Cart page top bar with steps and a continue-shopping option.
 */
function shahd_cart_page_top() {
	$count = ( WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	echo '<div class="shahd-cart-top">';
	shahd_checkout_steps_markup( 1 );
	echo '<div class="shahd-cart-top-actions">';
	echo '<span class="shahd-cart-top-count">' . esc_html( shahd_fa_digits( $count ) ) . ' قلم در سبد</span>';
	echo '<a class="shahd-continue" href="' . esc_url( shahd_shop_url() ) . '">ادامه خرید <span aria-hidden="true">←</span></a>';
	echo '</div>';
	echo '</div>';
}
add_action( 'woocommerce_before_cart', 'shahd_cart_page_top', 5 );

/**
 * Checkout page progress steps.
 */
function shahd_checkout_page_top() {
	echo '<div class="shahd-checkout-top">';
	echo '<h2 class="screen-reader-text">اطلاعات سفارش</h2>';
	shahd_checkout_steps_markup( 2 );
	echo '</div>';
}
add_action( 'woocommerce_before_checkout_form', 'shahd_checkout_page_top', 5 );

/**
 * Add practical notes under cart totals.
 */
function shahd_cart_totals_extras() {
	if ( ! WC()->cart ) {
		return;
	}
	$remaining = 2000000 - (float) WC()->cart->get_subtotal();
	echo '<div class="shahd-cart-assurance">';
	if ( $remaining > 0 ) {
		echo '<p><span class="shahd-cart-assurance-icon" aria-hidden="true">✦</span> برای ارسال رایگان، ' . wp_kses_post( wc_price( $remaining ) ) . ' دیگر خرید کنید.</p>';
	} else {
		echo '<p><span class="shahd-cart-assurance-icon" aria-hidden="true">✓</span> ارسال سفارش شما رایگان است.</p>';
	}
	echo '<p><span class="shahd-cart-assurance-icon" aria-hidden="true">✓</span> پرداخت در محل و بسته‌بندی ایمن.</p>';
	echo '</div>';
}
add_action( 'woocommerce_after_cart_totals', 'shahd_cart_totals_extras' );

/**
 * Notes and back-to-cart link under the checkout order summary.
 */
function shahd_checkout_summary_note() {
	echo '<div class="shahd-checkout-assurance">';
	echo '<p><span aria-hidden="true">✓</span> اطلاعات شما فقط برای پردازش سفارش استفاده می‌شود.</p>';
	echo '<a class="textlink" href="' . esc_url( wc_get_cart_url() ) . '">بازگشت به سبد خرید</a>';
	echo '</div>';
}
add_action( 'woocommerce_review_order_after_submit', 'shahd_checkout_summary_note' );

/**
 * Only Iran is supported; inherit the store country and remove the field.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function shahd_checkout_remove_country_field( $fields ) {
	unset( $fields['billing']['billing_country'] );
	unset( $fields['shipping']['shipping_country'] );
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'shahd_checkout_remove_country_field' );

/**
 * Default checkout country.
 *
 * @return string
 */
function shahd_checkout_default_country() {
	return 'IR';
}
add_filter( 'default_checkout_billing_country', 'shahd_checkout_default_country' );
add_filter( 'default_checkout_shipping_country', 'shahd_checkout_default_country' );

/**
 * Ensure posted checkout data always has the Iran country.
 *
 * @param array $data Posted data.
 * @return array
 */
function shahd_checkout_posted_country( $data ) {
	$data['billing_country']  = 'IR';
	$data['shipping_country'] = 'IR';
	return $data;
}
add_filter( 'woocommerce_checkout_posted_data', 'shahd_checkout_posted_country' );

/**
 * Prefer free shipping when the cart qualifies for it.
 *
 * @param string $chosen_method    Chosen method ID.
 * @param array  $available_methods Available rates.
 * @param array  $package          Package.
 * @return string
 */
function shahd_prefer_free_shipping( $chosen_method, $available_methods, $package ) {
	if ( ! WC()->cart || WC()->cart->get_subtotal() < 2000000 ) {
		return $chosen_method;
	}
	foreach ( (array) $available_methods as $rate ) {
		if ( isset( $rate->method_id ) && 'free_shipping' === $rate->method_id ) {
			return $rate->id;
		}
	}
	return $chosen_method;
}
add_filter( 'woocommerce_shipping_chosen_method', 'shahd_prefer_free_shipping', 10, 3 );

/**
 * Small service highlights below cart items.
 */
function shahd_cart_benefits() {
	echo '<div class="shahd-cart-benefits">';
	echo '<div><span aria-hidden="true">✦</span><strong>ارسال به سراسر ایران</strong><p>سفارش‌ها با بسته‌بندی محافظ ارسال می‌شوند.</p></div>';
	echo '<div><span aria-hidden="true">✓</span><strong>بسته‌بندی ایمن</strong><p>شیشه‌ها در بسته‌بندی چندلایه قرار می‌گیرند.</p></div>';
	echo '<div><span aria-hidden="true">☎</span><strong>پشتیبانی خرید</strong><p>برای انتخاب عسل مناسب، با ما تماس بگیرید.</p></div>';
	echo '</div>';
}
add_action( 'woocommerce_after_cart_table', 'shahd_cart_benefits' );

/**
 * Remove scripts and styles that are not needed on the current request.
 */
function shahd_optimize_frontend_assets() {
	if ( is_admin() ) {
		return;
	}

	$is_woo_account = function_exists( 'is_account_page' ) && is_account_page();
	// Cart and checkout use native forms and the theme's small vanilla script.
	// Only the account area needs WooCommerce's interactive scripts.
	$keep_woo_scripts = $is_woo_account;

	// These are never needed by the custom cart/checkout UI.
	wp_dequeue_script( 'sourcebuster-js' );
	wp_dequeue_script( 'wc-order-attribution' );
	wp_dequeue_script( 'select2' );
	wp_dequeue_script( 'selectWoo' );
	wp_dequeue_style( 'select2' );
	wp_dequeue_style( 'select2-css' );
	wp_deregister_script( 'wp-embed' );

	// The theme does not use the block editor styles on the front end.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );

	if ( ! is_admin_bar_showing() ) {
		wp_dequeue_style( 'dashicons' );
	}

	if ( $keep_woo_scripts ) {
		return;
	}

	// The storefront pages use our vanilla JS; WooCommerce scripts are only
	// needed on cart, checkout and account screens.
	global $wp_scripts;
	if ( $wp_scripts instanceof WP_Scripts ) {
		foreach ( (array) $wp_scripts->queue as $handle ) {
			if ( preg_match( '/^(wc-|woocommerce|select2|selectWoo)/', $handle ) ) {
				wp_dequeue_script( $handle );
			}
		}
	}

	wp_dequeue_script( 'jquery' );
	wp_dequeue_script( 'jquery-core' );
	wp_dequeue_script( 'jquery-migrate' );
}
add_action( 'wp_enqueue_scripts', 'shahd_optimize_frontend_assets', 100 );

/**
 * Remove small core head links that are not used by this theme.
 */
function shahd_clean_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'shahd_clean_head' );

/**
 * Defer jQuery and WooCommerce scripts on cart/checkout/account screens.
 * They stay in dependency order and stop blocking the first paint.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 * @param string $src    Source.
 * @return string
 */
function shahd_defer_transaction_scripts( $tag, $handle, $src ) {
	$is_woo_account = function_exists( 'is_account_page' ) && is_account_page();
	// Cart and checkout use native forms and the theme's small vanilla script.
	// Only the account area needs WooCommerce's interactive scripts.
	$keep_woo_scripts = $is_woo_account;
	if ( ! $is_woo_flow || false !== strpos( $tag, ' defer' ) ) {
		return $tag;
	}

	$force = in_array( $handle, array( 'jquery', 'jquery-core', 'jquery-migrate' ), true );
	$woo   = $src && false !== strpos( $src, '/plugins/woocommerce/assets/js/' );
	if ( ! $force && ! $woo ) {
		return $tag;
	}

	return preg_replace( '/<script\s/', '<script defer ', $tag, 1 );
}
add_filter( 'script_loader_tag', 'shahd_defer_transaction_scripts', 20, 3 );


/**
 * Use the small thumbnail in cart rows instead of the full product image.
 *
 * @param string $image     Image HTML.
 * @param array  $cart_item Cart item.
 * @param string $key       Cart key.
 * @return string
 */
function shahd_cart_item_thumbnail( $image, $cart_item, $key ) {
	if ( empty( $cart_item['data'] ) || ! $cart_item['data'] instanceof WC_Product ) {
		return $image;
	}
	$image_id = $cart_item['data']->get_image_id();
	if ( ! $image_id ) {
		return $image;
	}
	return wp_get_attachment_image(
		$image_id,
		'thumbnail',
		false,
		array(
			'alt'     => $cart_item['data']->get_name(),
			'loading' => 'lazy',
			'sizes'   => '78px',
		)
	);
}
add_filter( 'woocommerce_cart_item_thumbnail', 'shahd_cart_item_thumbnail', 10, 3 );
