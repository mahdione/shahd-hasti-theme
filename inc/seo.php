<?php
/**
 * SEO metadata, Open Graph and structured data.
 *
 * @package Shahd_Hasti
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current canonical URL for archives and singular pages.
 *
 * @return string
 */
function shahd_current_url() {
	if ( is_paged() ) {
		return get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		return $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return shahd_shop_url();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}
	if ( is_search() ) {
		return get_search_link();
	}

	return home_url( '/' );
}

/**
 * Page title used in metadata and schema.
 *
 * @return string
 */
function shahd_seo_title() {
	if ( is_front_page() ) {
		return get_bloginfo( 'name' );
	}
	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		return $blog_id ? get_the_title( $blog_id ) : 'بلاگ';
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		return function_exists( 'woocommerce_page_title' ) ? woocommerce_page_title( false ) : 'فروشگاه';
	}
	if ( is_singular() ) {
		return get_the_title();
	}
	if ( is_category() ) {
		return single_cat_title( '', false );
	}
	if ( is_tag() ) {
		return single_tag_title( '', false );
	}
	if ( is_author() ) {
		return get_the_author();
	}
	if ( is_date() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}
	if ( is_search() ) {
		return 'نتایج جست‌وجو برای «' . get_search_query() . '»';
	}
	if ( is_404() ) {
		return 'صفحه پیدا نشد';
	}
	return get_bloginfo( 'name' );
}

/**
 * Best image for social sharing and schema.
 *
 * @return string
 */
function shahd_seo_image() {
	if ( is_front_page() ) {
		return shahd_asset( 'img/mountain-1200.webp' );
	}

	$image_id = 0;
	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			$image_id = $product->get_image_id();
		}
	} elseif ( is_singular() ) {
		$image_id = get_post_thumbnail_id();
	} elseif ( is_home() ) {
		$latest = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
		if ( $latest ) {
			$image_id = get_post_thumbnail_id( $latest[0] );
		}
	}

	if ( $image_id ) {
		$url = wp_get_attachment_image_url( $image_id, 'large' );
		if ( $url ) {
			return $url;
		}
	}

	$icon = get_site_icon_url( 512 );
	return $icon ? $icon : shahd_asset( 'img/stage-0.webp' );
}

/**
 * Open Graph, Twitter and canonical tags.
 */
function shahd_social_meta() {
	if ( is_admin() ) {
		return;
	}

	$url         = shahd_current_url();
	$title       = wp_get_document_title();
	$description = shahd_meta_description();
	$image       = shahd_seo_image();
	$type        = 'website';

	if ( function_exists( 'is_product' ) && is_product() ) {
		$type = 'product';
	} elseif ( is_singular( 'post' ) ) {
		$type = 'article';
	}

	echo "\n" . '<meta property="og:locale" content="fa_IR">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";

	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c' ) ) . '">' . "\n";
	}

	if ( ! is_singular() && ! is_search() && ! is_404() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	if ( is_paged() ) {
		global $wp_query;
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		if ( $paged > 1 ) {
			echo '<link rel="prev" href="' . esc_url( get_pagenum_link( $paged - 1 ) ) . '">' . "\n";
		}
		if ( $wp_query && $paged < (int) $wp_query->max_num_pages ) {
			echo '<link rel="next" href="' . esc_url( get_pagenum_link( $paged + 1 ) ) . '">' . "\n";
		}
	}
}

/**
 * Avoid repeating the brand name in document titles.
 *
 * @param array $parts Title parts.
 * @return array
 */
function shahd_document_title_parts( $parts ) {
	if ( isset( $parts['title'], $parts['site'] ) && false !== mb_stripos( $parts['title'], get_bloginfo( 'name' ) ) ) {
		unset( $parts['site'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'shahd_document_title_parts' );
add_action( 'wp_head', 'shahd_social_meta', 2 );

/**
 * Allow large image previews for rich results.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function shahd_robots_directives( $robots ) {
	$robots['max-image-preview'] = 'large';
	if ( is_404() || is_search() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'shahd_robots_directives' );

/**
 * Build a schema image URL array for a product.
 *
 * @param WC_Product $product Product.
 * @return array
 */
function shahd_product_schema_images( $product ) {
	$ids  = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
	$urls = array();
	foreach ( $ids as $id ) {
		$url = wp_get_attachment_image_url( $id, 'large' );
		if ( $url ) {
			$urls[] = $url;
		}
	}
	if ( ! $urls ) {
		$urls[] = shahd_asset( 'img/stage-3.webp' );
	}
	return $urls;
}

/**
 * Schema graph for the current page.
 */
function shahd_schema_markup() {
	if ( is_admin() ) {
		return;
	}

	$home        = home_url( '/' );
	$url         = shahd_current_url();
	$title       = shahd_seo_title();
	$description = shahd_meta_description();
	$language    = get_bloginfo( 'language' ) ? get_bloginfo( 'language' ) : 'fa-IR';
	$logo        = get_site_icon_url( 512 );
	$logo        = $logo ? $logo : shahd_asset( 'img/stage-0.webp' );
	$org_id      = $home . '#organization';
	$site_id     = $home . '#website';
	$page_id     = $url . '#webpage';
	$breadcrumb_id = $url . '#breadcrumb';

	$graph = array();

	$graph[] = array(
		'@type' => 'Organization',
		'@id'   => $org_id,
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
		'logo'  => array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		),
	);

	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => $site_id,
		'url'       => $home,
		'name'      => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'inLanguage' => $language,
		'publisher' => array( '@id' => $org_id ),
	);

	$page_type = 'WebPage';
	if ( is_front_page() ) {
		$page_type = 'WebPage';
	} elseif ( is_page_template( 'page-templates/about.php' ) ) {
		$page_type = 'AboutPage';
	} elseif ( is_page_template( 'page-templates/contact.php' ) ) {
		$page_type = 'ContactPage';
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$page_type = 'ItemPage';
	} elseif ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		$page_type = 'CollectionPage';
	} elseif ( is_home() || is_category() || is_tag() || is_author() || is_date() ) {
		$page_type = 'CollectionPage';
	} elseif ( is_search() ) {
		$page_type = 'SearchResultsPage';
	} elseif ( is_singular( 'post' ) ) {
		$page_type = 'ItemPage';
	}

	$page = array(
		'@type'       => $page_type,
		'@id'         => $page_id,
		'url'         => $url,
		'name'        => $title,
		'description' => $description,
		'inLanguage'  => $language,
		'isPartOf'    => array( '@id' => $site_id ),
		'breadcrumb'  => array( '@id' => $breadcrumb_id ),
	);

	$image = shahd_seo_image();
	if ( $image ) {
		$page['primaryImageOfPage'] = array(
			'@type' => 'ImageObject',
			'url'   => $image,
		);
	}

	$product_schema = null;
	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			$price_toman = (float) $product->get_price();
			$product_schema = array(
				'@type'       => 'Product',
				'@id'         => $url . '#product',
				'name'        => $product->get_name(),
				'url'         => $url,
				'description' => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
				'image'       => shahd_product_schema_images( $product ),
				'sku'         => $product->get_sku(),
				'brand'       => array(
					'@type' => 'Brand',
					'name'  => get_bloginfo( 'name' ),
				),
			);
			if ( $price_toman > 0 ) {
				$product_schema['offers'] = array(
					'@type'         => 'Offer',
					'url'           => $url,
					'priceCurrency' => 'IRR',
					'price'         => (string) ( $price_toman * 10 ),
					'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
					'itemCondition' => 'https://schema.org/NewCondition',
					'seller'        => array( '@id' => $org_id ),
				);
			}
			$categories = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
			if ( $categories && ! is_wp_error( $categories ) ) {
				$product_schema['category'] = implode( '، ', $categories );
			}
			$page['mainEntity'] = array( '@id' => $url . '#product' );
			$graph[]            = $product_schema;
		}
	}

	if ( is_singular( 'post' ) ) {
		$post_id   = get_the_ID();
		$image_ids = array_filter( array( get_post_thumbnail_id( $post_id ) ) );
		$images    = array();
		foreach ( $image_ids as $image_id ) {
			$image_url = wp_get_attachment_image_url( $image_id, 'large' );
			if ( $image_url ) {
				$images[] = $image_url;
			}
		}
		$categories = get_the_category( $post_id );
		$article    = array(
			'@type'            => 'BlogPosting',
			'@id'              => $url . '#article',
			'headline'         => get_the_title(),
			'description'      => shahd_meta_description(),
			'datePublished'    => get_the_date( 'c', $post_id ),
			'dateModified'     => get_the_modified_date( 'c', $post_id ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ),
			),
			'publisher'        => array( '@id' => $org_id ),
			'mainEntityOfPage' => array( '@id' => $page_id ),
			'inLanguage'       => $language,
		);
		if ( $images ) {
			$article['image'] = $images;
		}
		if ( $categories ) {
			$article['articleSection'] = $categories[0]->name;
		}
		$page['mainEntity'] = array( '@id' => $url . '#article' );
		$graph[]            = $article;
	}

	$item_list = null;
	$current_posts = isset( $GLOBALS['wp_query']->posts ) ? (array) $GLOBALS['wp_query']->posts : array();

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
		$product_posts = array_filter(
			$current_posts,
			function ( $item ) {
				return 'product' === get_post_type( $item );
			}
		);
		$products      = array();
		foreach ( array_slice( array_values( $product_posts ), 0, 12 ) as $item ) {
			$product = wc_get_product( $item->ID );
			if ( $product ) {
				$products[] = $product;
			}
		}
		$items = array();
		foreach ( $products as $index => $item ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'url'      => $item->get_permalink(),
				'name'     => $item->get_name(),
			);
		}
		if ( $items ) {
			$item_list = array(
				'@type'           => 'ItemList',
				'@id'             => $url . '#itemlist',
				'numberOfItems'   => count( $items ),
				'itemListElement' => $items,
			);
		}
	} elseif ( is_home() || is_category() || is_tag() || is_author() || is_date() ) {
		$items = array();
		foreach ( array_slice( array_values( $current_posts ), 0, 10 ) as $index => $item ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'url'      => get_permalink( $item ),
				'name'     => get_the_title( $item ),
			);
		}
		if ( $items ) {
			$item_list = array(
				'@type'           => 'ItemList',
				'@id'             => $url . '#itemlist',
				'numberOfItems'   => count( $items ),
				'itemListElement' => $items,
			);
		}
	}

	if ( $item_list ) {
		$page['mainEntity'] = array( '@id' => $url . '#itemlist' );
		$graph[]            = $item_list;
	}

	$graph[] = $page;

	$breadcrumbs = shahd_breadcrumb_items();
	if ( $breadcrumbs ) {
		$list = array();
		foreach ( $breadcrumbs as $index => $crumb ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $crumb['label'],
			);
			$item['item'] = isset( $crumb['url'] ) ? $crumb['url'] : $url;
			$list[]      = $item;
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $breadcrumb_id,
			'itemListElement' => $list,
		);
	}

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	);

	if ( $json ) {
		echo '<script type="application/ld+json">' . str_replace( '</', '<\/', $json ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'shahd_schema_markup', 20 );
