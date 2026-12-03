<?php
/**
 * شهد هستی — theme bootstrap.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

define( 'SHAHD_VERSION', '1.4.0' );
define( 'SHAHD_BUILD', '2026-12-03-performance-seo' );
define( 'SHAHD_DIR', get_template_directory() );
define( 'SHAHD_URI', get_template_directory_uri() );

require_once SHAHD_DIR . '/inc/contact.php';
require_once SHAHD_DIR . '/inc/woocommerce.php';
require_once SHAHD_DIR . '/inc/updater.php';
require_once SHAHD_DIR . '/inc/demo-content.php';
require_once SHAHD_DIR . '/inc/seo.php';

/**
 * Theme setup.
 */
function shahd_setup() {
	load_theme_textdomain( 'shahd-hasti-theme', SHAHD_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 90,
		'width'       => 120,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 640,
		'single_image_width'    => 1000,
		'product_grid'          => array(
			'default_rows'    => 3,
			'min_rows'        => 1,
			'default_columns' => 3,
			'min_columns'     => 1,
			'max_columns'     => 3,
		),
	) );

	add_post_type_support( 'page', 'excerpt' );
	add_image_size( 'shahd-card', 640, 640, false );

	register_nav_menus( array(
		'primary' => 'منوی اصلی',
		'footer'  => 'منوی پایین صفحه',
	) );
}
add_action( 'after_setup_theme', 'shahd_setup' );

/**
 * The design is RTL-only; keep the correct direction even on a site whose
 * WordPress locale is not Persian yet.
 *
 * @param string $output Language attributes.
 * @return string
 */
function shahd_force_rtl_direction( $output ) {
	$output = preg_replace( '/\s*dir=(["\']).*?\1/i', '', $output );
	return trim( $output ) . ' dir="rtl"';
}
add_filter( 'language_attributes', 'shahd_force_rtl_direction' );

/**
 * Front-end assets.
 */
function shahd_assets() {
	$version       = SHAHD_VERSION;
	$style_version = filemtime( SHAHD_DIR . '/style.css' );
	$app_version   = filemtime( SHAHD_DIR . '/assets/js/app.js' );

	wp_enqueue_style( 'shahd-style', get_stylesheet_uri(), array(), $style_version );

	wp_enqueue_script(
		'shahd-app',
		SHAHD_URI . '/assets/js/app.js',
		array(),
		$app_version,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	wp_localize_script( 'shahd-app', 'shahdShop', array(
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'shahd_ajax' ),
		'cartUrl'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
		'checkoutUrl' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
		'shopUrl'   => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		'strings'   => array(
			'added'   => 'به سبد خرید اضافه شد',
			'error'   => 'افزودن به سبد انجام نشد. دوباره تلاش کنید.',
			'loading' => 'در حال افزودن…',
		),
	) );

	if ( is_front_page() || is_page_template( 'page-templates/journey.php' ) ) {
		$journey_deps = array();
		if ( ! wp_is_mobile() ) {
			wp_enqueue_script(
				'shahd-gsap',
				SHAHD_URI . '/assets/js/gsap.min.js',
				array(),
				'3.12.5',
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);
			wp_enqueue_script(
				'shahd-scrolltrigger',
				SHAHD_URI . '/assets/js/ScrollTrigger.min.js',
				array( 'shahd-gsap' ),
				'3.12.5',
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);
			$journey_deps = array( 'shahd-gsap', 'shahd-scrolltrigger' );
		}

		wp_enqueue_script(
			'shahd-journey',
			SHAHD_URI . '/assets/js/journey.js',
			$journey_deps,
			$version,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_localize_script( 'shahd-journey', 'shahdJourney', shahd_journey_data() );
	}
}
add_action( 'wp_enqueue_scripts', 'shahd_assets' );

/**
 * Meta description for the current request.
 *
 * @return string
 */
function shahd_meta_description() {
	$description = '';

	if ( is_front_page() ) {
		$description = 'از شکوفه تا شیشه، مسیر عسل کوهستان را دنبال کنید و عسل دلخواهتان را انتخاب کنید.';
	} elseif ( function_exists( 'is_cart' ) && is_cart() ) {
		$description = 'سبد خرید شهد هستی؛ اقلام انتخابی خود را بررسی کنید و سفارش عسل طبیعی کوهستان را تکمیل کنید.';
	} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$description = 'تکمیل سفارش عسل طبیعی شهد هستی؛ اطلاعات ارسال و پرداخت را وارد کنید.';
	} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$description = 'حساب کاربری شهد هستی؛ سفارش‌ها و اطلاعات حساب خود را مدیریت کنید.';
	} elseif ( is_singular() ) {
		$description = get_the_excerpt();
		if ( ! $description ) {
			$description = wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) );
		}
	} elseif ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() ) ) {
		$shop_id     = wc_get_page_id( 'shop' );
		$description = get_post_field( 'post_excerpt', $shop_id );
	} elseif ( is_home() ) {
		$blog_id     = (int) get_option( 'page_for_posts' );
		$description = $blog_id ? get_post_field( 'post_excerpt', $blog_id ) : '';
	} elseif ( is_404() ) {
		$description = 'صفحهٔ موردنظر پیدا نشد.';
	}
	if ( ! $description ) {
		$description = get_bloginfo( 'description' );
	}

	return wp_trim_words( wp_strip_all_tags( $description ), 32, '…' );
}

/**
 * Preload the most likely LCP image for the current request.
 */
function shahd_preload_lcp_image() {
	if ( is_front_page() ) {
		printf(
			'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n",
			esc_url( shahd_asset( 'img/mountain-1200.webp' ) ),
			esc_attr( shahd_hero_srcset() )
		);
		return;
	}

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		printf(
			'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="(max-width: 760px) 42vw, 245px" fetchpriority="high">' . "\n",
			esc_url( shahd_asset( 'img/stage-0-480.webp' ) ),
			esc_attr( shahd_asset( 'img/stage-0-320.webp' ) . ' 320w, ' . shahd_asset( 'img/stage-0-480.webp' ) . ' 480w, ' . shahd_asset( 'img/stage-0.webp' ) . ' 627w' )
		);
		return;
	}

	if ( is_page_template( 'page-templates/about.php' ) ) {
		printf(
			'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n",
			esc_url( shahd_asset( 'img/mountain-1200.webp' ) ),
			esc_attr( shahd_hero_srcset() )
		);
		return;
	}

	$image_id = 0;
	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			$image_id = $product->get_image_id();
		}
	} elseif ( is_singular( 'post' ) ) {
		$image_id = get_post_thumbnail_id();
	} elseif ( is_home() ) {
		$latest = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
		if ( $latest ) {
			$image_id = get_post_thumbnail_id( $latest[0] );
		}
	}

	if ( $image_id ) {
		$src    = wp_get_attachment_image_url( $image_id, 'large' );
		$srcset = wp_get_attachment_image_srcset( $image_id, 'large' );
		$sizes  = ( function_exists( 'is_product' ) && is_product() ) ? '(max-width: 760px) 90vw, 50vw' : '(max-width: 760px) 100vw, 50vw';
		if ( $src ) {
			printf(
				'<link rel="preload" as="image" href="%s"%s fetchpriority="high">' . "\n",
				esc_url( $src ),
				$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '" imagesizes="' . esc_attr( $sizes ) . '"' : ''
			);
		}
	}
}

/**
 * Head assets: font preloads, LCP image and description.
 */
function shahd_head_assets() {
	echo '<meta name="theme-color" content="#ffdf87">' . "\n";
	printf(
		'<link rel="preload" as="style" href="%s">' . "\n",
		esc_url( add_query_arg( 'ver', (string) filemtime( SHAHD_DIR . '/style.css' ), get_stylesheet_uri() ) )
	);
	echo '<link rel="preload" href="' . esc_url( SHAHD_URI . '/assets/fonts/Estedad-arabic.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	shahd_preload_lcp_image();

	$description = shahd_meta_description();
	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'shahd_head_assets', 1 );

/**
 * Responsive srcset for the hero image.
 *
 * @return string
 */
function shahd_hero_srcset() {
	return implode(
		', ',
		array(
			shahd_asset( 'img/mountain-480.webp' ) . ' 480w',
			shahd_asset( 'img/mountain-800.webp' ) . ' 800w',
			shahd_asset( 'img/mountain-1200.webp' ) . ' 1200w',
			shahd_asset( 'img/mountain.webp' ) . ' 1536w',
		)
	);
}

/**
 * Return a theme asset URL.
 *
 * @param string $path Relative path under assets/.
 * @return string
 */
function shahd_asset( $path ) {
	return SHAHD_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Convert Latin digits to Persian digits.
 *
 * @param string $text Text.
 * @return string
 */
function shahd_fa_digits( $text ) {
	return strtr(
		(string) $text,
		array(
			'0' => '۰',
			'1' => '۱',
			'2' => '۲',
			'3' => '۳',
			'4' => '۴',
			'5' => '۵',
			'6' => '۶',
			'7' => '۷',
			'8' => '۸',
			'9' => '۹',
		)
	);
}

/**
 * Persian digits inside WooCommerce formatted prices.
 */
add_filter( 'formatted_woocommerce_price', 'shahd_fa_digits', 20 );

/**
 * Journey data for the pinned scroll story.
 *
 * @return array
 */
function shahd_journey_data() {
	return array(
		'images'  => array(
			shahd_asset( 'img/stage-0.webp' ),
			shahd_asset( 'img/stage-1.webp' ),
			shahd_asset( 'img/stage-2.webp' ),
			shahd_asset( 'img/stage-3.webp' ),
		),
		'shopUrl' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		'stages'  => array(
			array(
				'name'        => 'شکوفه‌ها',
				'icon'        => 'flower',
				'title'       => 'آغاز در گل‌های وحشی',
				'description' => 'در دامنه‌های کوهستان، زنبورها از گلی به گل دیگر می‌روند. عطر هر شکوفه، نخستین نشانهٔ طعمی است که به شیشه می‌رسد.',
			),
			array(
				'name'        => 'درون کندو',
				'icon'        => 'comb',
				'title'       => 'آرامش در خانه‌های مومی',
				'description' => 'زنبورها شهد را در خانه‌های شش‌ضلعی شان می‌گذارند. با کاهش رطوبت، عسل غلیظ می‌شود و لایه‌ای از موم روی آن را می‌پوشاند.',
			),
			array(
				'name'        => 'برداشت عسل',
				'icon'        => 'dip',
				'title'       => 'برداشت از شان رسیده',
				'description' => 'زنبوردار قاب‌های رسیده را جدا می‌کند. پس از برداشتن لایهٔ موم، عسل از شان بیرون می‌آید و تکه‌های موم از آن جدا می‌شوند.',
			),
			array(
				'name'        => 'شیشهٔ عسل',
				'icon'        => 'jar',
				'title'       => 'کوهستان در یک شیشه',
				'description' => 'شیشه از عسل پر می‌شود و درپوش و برچسب سر جای خود می‌نشینند. حالا عطر آن شکوفه‌ها آماده است تا به سفره برسد.',
			),
		),
	);
}

/**
 * SVG symbol sprite from the original design.
 */
function shahd_svg_icons() {
	?>
	<svg class="defs" xmlns="http://www.w3.org/2000/svg"><defs>
	<symbol id="mount" viewBox="0 0 56 40"><path d="m2 32 14-17 5 5L31 5l23 27M12 32l14-17m-4 18 10-13 9 12M26 13l5 4 3-3" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="bag" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M5 8h14l1.2 13H3.8L5 8Z"/><path d="M8.5 9V6a3.5 3.5 0 1 1 7 0v3"/></g></symbol>
	<symbol id="check" viewBox="0 0 24 24"><path d="m4 12 6 6L20 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="trash" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5"/></g></symbol>
	<symbol id="minus" viewBox="0 0 24 24"><path d="M5 12h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
	<symbol id="alert" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 3 2.5 20h19L12 3Z"/><path d="M12 9v5"/><circle cx="12" cy="17.2" r=".6" fill="currentColor" stroke="none"/></g></symbol>
	<symbol id="flower" viewBox="0 0 36 36"><g stroke="currentColor" stroke-width="1.4" fill="none"><path d="M18 22v11m0-4c-6 0-8-4-8-7 5 0 8 3 8 7Zm0 1c5 0 8-4 8-6-4 0-7 2-8 6Z"/><path d="M15 10c-6-8 5-12 6-2 7-5 12 4 3 7 7 6-1 13-6 5-5 8-13 1-7-5-9-2-5-12 4-5Z"/><circle cx="18" cy="14" r="3.1"/></g></symbol>
	<symbol id="comb" viewBox="0 0 36 36"><g fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="m10 4 7 4v8l-7 4-7-4V8Zm14 0 7 4v8l-7 4-7-4V8Zm-7 12 7 4v8l-7 4-7-4v-8Z"/></g></symbol>
	<symbol id="dip" viewBox="0 0 36 36"><g transform="rotate(42 18 18)" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16.4 17v14a1.6 1.6 0 0 0 3.2 0V17"/><rect x="11" y="3" width="14" height="16" rx="6"/><path d="M12 7h12m-13 4h14m-13 4h12"/></g></symbol>
	<symbol id="jar" viewBox="0 0 36 36"><g stroke="currentColor" stroke-width="1.5" fill="none"><rect x="9" y="3" width="18" height="5" rx="1.7"/><path d="M11 8v3l-2 2c-1 1-1 2-1 4v13q0 2 3 2h14q3 0 3-2V16q0-2-2-4l-1-1V8Z"/><path d="M8 17h20M8 25h20m-14-4 3-3 3 4 2-2 2 3"/></g></symbol>
	<symbol id="bee" viewBox="0 0 60 56"><g stroke="currentColor" stroke-width="1.8" stroke-linecap="round" fill="none"><path d="M29 27C9 29 6 20 12 15c7-5 17 2 17 12Zm1-3C19 11 22 4 28 5s9 10 2 19Z"/><path d="M16 33c3-10 15-12 23-5 6 7 0 14-9 14-8-1-11-7-14-9Zm4-5c0 5 6 11 11 13m-5-15c-1 5 6 12 11 13m-3-15 3-5m0 7 6-4m-22 16-4 6m12-5-3 6"/><circle cx="41" cy="29" r="4.3"/></g></symbol>
	</defs></svg>
	<?php
}

/**
 * Brand block.
 *
 * @param bool $link Wrap in a link to the front page.
 */
function shahd_brand( $link = true ) {
	$name = get_bloginfo( 'name' );
	$mark = '<svg aria-hidden="true"><use href="#mount"/></svg><span><b>' . esc_html( $name ) . '</b><small>SHAHD HASTI</small></span>';
	if ( $link ) {
		printf(
			'<a class="brand" href="%1$s">%2$s</a>',
			esc_url( home_url( '/' ) ),
			$mark // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		return;
	}
	echo '<span class="brand">' . $mark . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * URL of the blog index.
 *
 * @return string
 */
function shahd_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	return $page_id ? get_permalink( $page_id ) : home_url( '/' );
}

/**
 * URL of the shop.
 *
 * @return string
 */
function shahd_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
}

/**
 * Page URL by slug, falling back to a pretty permalink.
 *
 * @param string $slug Page slug.
 * @param string $fallback Fallback path.
 * @return string
 */
function shahd_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( $fallback ? $fallback : '/' . $slug . '/' );
}

/**
 * Primary menu fallback.
 */
function shahd_primary_menu_fallback() {
	$items = array(
		shahd_shop_url()        => 'فروشگاه',
		shahd_page_url( 'journey' ) => 'مسیر تولید',
		shahd_blog_url()        => 'بلاگ',
		shahd_page_url( 'about' )   => 'دربارهٔ ما',
		shahd_page_url( 'contact' ) => 'تماس با ما',
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer menu fallback.
 */
function shahd_footer_menu_fallback() {
	shahd_primary_menu_fallback();
}

/**
 * Breadcrumb items used by the visual breadcrumb and schema.
 *
 * @return array<int,array{label:string,url?:string}>
 */
function shahd_breadcrumb_items() {
	$crumbs = array(
		array(
			'label' => 'خانه',
			'url'   => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return $crumbs;
	}

	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_category() || is_product_tag() || is_product() ) ) {
		$crumbs[] = array(
			'label' => 'فروشگاه',
			'url'   => shahd_shop_url(),
		);
		if ( is_product_category() || is_product_tag() ) {
			$crumbs[] = array( 'label' => single_term_title( '', false ) );
		} elseif ( is_product() ) {
			$crumbs[] = array( 'label' => get_the_title() );
		}
	} elseif ( is_home() ) {
		$crumbs[] = array( 'label' => 'بلاگ' );
	} elseif ( is_singular( 'post' ) ) {
		$crumbs[] = array(
			'label' => 'بلاگ',
			'url'   => shahd_blog_url(),
		);
		$crumbs[] = array( 'label' => get_the_title() );
	} elseif ( is_category() || is_tag() || is_author() || is_date() ) {
		$crumbs[] = array(
			'label' => 'بلاگ',
			'url'   => shahd_blog_url(),
		);
		if ( is_category() ) {
			$archive_label = single_cat_title( '', false );
		} elseif ( is_tag() ) {
			$archive_label = single_tag_title( '', false );
		} elseif ( is_author() ) {
			$archive_label = get_the_author();
		} else {
			$archive_label = wp_strip_all_tags( get_the_archive_title() );
		}
		$crumbs[] = array( 'label' => $archive_label );
	} elseif ( is_search() ) {
		$crumbs[] = array( 'label' => 'جست‌وجو: ' . get_search_query() );
	} elseif ( is_404() ) {
		$crumbs[] = array( 'label' => 'صفحه پیدا نشد' );
	} elseif ( is_page() ) {
		$crumbs[] = array( 'label' => get_the_title() );
	}

	return $crumbs;
}

/**
 * Breadcrumb matching the static design.
 */
function shahd_breadcrumb() {
	$crumbs = shahd_breadcrumb_items();
	if ( ! $crumbs ) {
		return;
	}

	echo '<nav class="crumb" aria-label="مسیر صفحه">';
	$last = count( $crumbs ) - 1;
	foreach ( $crumbs as $index => $crumb ) {
		if ( $index > 0 ) {
			echo '<i aria-hidden="true">/</i>';
		}
		if ( isset( $crumb['url'] ) && $index !== $last ) {
			printf( '<a href="%s">%s</a>', esc_url( $crumb['url'] ), esc_html( $crumb['label'] ) );
		} else {
			printf( '<span aria-current="page">%s</span>', esc_html( $crumb['label'] ) );
		}
	}
	echo '</nav>';
}

/**
 * Human label for a post category.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function shahd_primary_category( $post_id = 0 ) {
	$categories = get_the_category( $post_id );
	return $categories ? $categories[0]->name : 'بلاگ شهد هستی';
}

/**
 * Featured image as a plate, with graceful fallbacks.
 *
 * @param int    $post_id Post ID.
 * @param string $size Image size.
 * @param string $class Extra class.
 * @param array  $attr  Extra image attributes.
 */
function shahd_plate_image( $post_id = 0, $size = 'large', $class = '', $attr = array() ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$attr    = wp_parse_args(
		$attr,
		array(
			'alt'      => get_the_title( $post_id ),
			'decoding' => 'async',
		)
	);
	echo '<div class="plate ' . esc_attr( $class ) . '">';
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( $post_id, $size, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		$loading = isset( $attr['loading'] ) ? $attr['loading'] : 'lazy';
		echo '<img src="' . esc_url( shahd_asset( 'img/stage-0.webp' ) ) . '" alt="" loading="' . esc_attr( $loading ) . '" decoding="async" width="627" height="627">';
	}
	echo '</div>';
}
