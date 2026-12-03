<?php
/**
 * One-click demo content importer.
 *
 * Adds "Appearance → محتوای دمو" and imports the theme demo (media,
 * products, posts, pages, menus and store settings) without creating
 * duplicate content when run more than once.
 *
 * @package Shahd_Hasti
 */

defined( 'ABSPATH' ) || exit;

define( 'SHAHD_DEMO_PAGE', 'shahd-demo-import' );

/**
 * Theme image assets used by the demo.
 *
 * @return array<string,array>
 */
function shahd_demo_assets() {
	return array(
		'mountain' => array(
			'file'  => 'mountain.webp',
			'title' => 'کوهستان شهد هستی',
			'alt'   => 'شیشهٔ شهد هستی در منظرهٔ کوهستان',
		),
		'stage0'   => array(
			'file'  => 'stage-0.webp',
			'title' => 'شکوفه‌های کوهستان',
			'alt'   => 'تصویرسازی شکوفه‌های زرد کوهستان و یک زنبور',
		),
		'stage1'   => array(
			'file'  => 'stage-1.webp',
			'title' => 'شان عسل',
			'alt'   => 'تصویرسازی شان عسل در کندو',
		),
		'stage2'   => array(
			'file'  => 'stage-2.webp',
			'title' => 'برداشت عسل',
			'alt'   => 'تصویرسازی قاشق چوبی عسل',
		),
		'stage3'   => array(
			'file'  => 'stage-3.webp',
			'title' => 'شیشهٔ عسل شهد هستی',
			'alt'   => 'شیشهٔ عسل شهد هستی',
		),
	);
}

/**
 * Demo products.
 *
 * @return array
 */
function shahd_demo_products_data() {
	return array(
		array(
			'name'        => 'عسل چندگیاه کوهستان',
			'slug'        => 'mountain-wildflower',
			'sku'         => 'SK-WILD',
			'price'       => '385000',
			'order'       => 0,
			'flavor'      => 'گلی و خوش‌عطر',
			'weight'      => '۵۰۰ گرم',
			'serve'       => 'نان و پنیر تازه',
			'excerpt'     => 'عسلی برای کسانی که عطر گل را در اولین قاشق دوست دارند. کنار نان گرم و پنیر تازه، رایحهٔ گلی آن بیشتر به چشم می‌آید.',
			'description' => 'عسل چندگیاه کوهستان از شهد گل‌های وحشی دامنه‌ها به دست می‌آید؛ عسلی گلی و خوش‌عطر که با نان گرم و پنیر تازه بهترین همراهی را دارد.',
		),
		array(
			'name'        => 'عسل آویشن',
			'slug'        => 'thyme',
			'sku'         => 'SK-THYME',
			'price'       => '425000',
			'order'       => 1,
			'flavor'      => 'گیاهی و پررنگ',
			'weight'      => '۵۰۰ گرم',
			'serve'       => 'پنیر خامه‌ای یا دمنوش ولرم',
			'excerpt'     => 'برای صبحانه‌ای با طعمی پررنگ‌تر، عسل آویشن را امتحان کنید. کنار پنیر خامه‌ای یا در یک فنجان دمنوش ولرم، عطر گیاهی‌اش را بهتر حس می‌کنید.',
			'description' => 'عسل آویشن رایحه‌ای گیاهی و پررنگ دارد. در دمنوش ولرم یا کنار پنیر خامه‌ای، طعم آن بیشتر به چشم می‌آید.',
		),
		array(
			'name'        => 'عسل گون',
			'slug'        => 'astragalus',
			'sku'         => 'SK-GON',
			'price'       => '365000',
			'order'       => 2,
			'flavor'      => 'ملایم و لطیف',
			'weight'      => '۵۰۰ گرم',
			'serve'       => 'ماست ساده یا فرنی',
			'excerpt'     => 'اگر شیرینی ملایمی برای صبحانه می‌خواهید، عسل گون انتخاب خوبی است. یک قاشق از آن کنار ماست ساده یا روی فرنی، طعم لطیفش را حفظ می‌کند.',
			'description' => 'عسل گون طعمی ملایم و لطیف دارد؛ برای کسانی که شیرینی آرام را کنار ماست ساده یا فرنی دوست دارند.',
		),
	);
}

/**
 * Demo journal posts.
 *
 * @return array
 */
function shahd_demo_posts_data() {
	return array(
		array(
			'slug'     => 'tasting-honey',
			'title'    => 'یک قاشق عسل را چطور بچشیم؟',
			'category' => 'tasting',
			'image'    => 'stage0',
			'excerpt'  => 'دو شیشه عسل را کنار هم بگذارید. این بار پیش از آن‌که بگویید کدام شیرین‌تر است، به عطر، بافت و مزه‌ای که در دهان می‌ماند توجه کنید.',
			'content'  => '<section><h2>اول، بدون نان و چای</h2><p>برای هر شیشه یک قاشق تمیز و خشک بردارید. مقدار کمی عسل بچشید و چند لحظه صبر کنید. نان، پنیر و چای را برای دور دوم بگذارید تا این بار فقط طعم خود عسل را بشناسید.</p></section>'
				. '<section><h2>برای عطرش یک کلمه پیدا کنید</h2><p>لازم نیست واژه‌های تخصصی بلد باشید. اگر بوی عسل یادآور گل خشک، دم‌کردهٔ گیاهی یا حتی مربای خانگی است، همان را یادداشت کنید. بعد سراغ شیشهٔ دوم بروید و ببینید همان واژه هنوز به کارتان می‌آید یا نه.</p></section>'
				. '<section><h2>حالا کنار صبحانه امتحان کنید</h2><p>روی دو تکه نان یکسان، به اندازهٔ مساوی از هر عسل بریزید. شاید طعمی که به‌تنهایی ترجیح می‌دادید با نان و پنیر انتخاب دومتان باشد. کنار اسم هر شیشه بنویسید بیشتر دوست دارید آن را با چه چیزی بخورید.</p></section>',
		),
		array(
			'slug'     => 'breakfast-pairings',
			'title'    => 'سه ترکیب ساده برای سفرهٔ صبحانه',
			'category' => 'table',
			'image'    => 'stage3',
			'excerpt'  => 'برای هر سه شیشه لازم نیست سه صبحانهٔ مفصل بسازید. یک تکه نان، کمی پنیر یا چند قاشق ماست برای پیدا کردن ترکیب دلخواهتان کافی است.',
			'content'  => '<section><h2>چندگیاه با نان گرم و پنیر تازه</h2><p>یک لایهٔ نازک پنیر روی نان بمالید. کمی عسل چندگیاه را درست پیش از خوردن اضافه کنید. یک لقمه را بدون گردو یا دارچین بچشید تا عطر گلی عسل در میان مزه‌های دیگر پیدا باشد.</p></section>'
				. '<section><h2>آویشن با پنیر خامه‌ای و گردو</h2><p>روی نان برشته کمی پنیر خامه‌ای بگذارید. چند تکه گردو و یک رشته عسل آویشن روی آن بریزید. اگر عطر گیاهی آویشن را بیشتر دوست دارید، گردو را کمتر کنید و یک لقمهٔ دیگر بچشید.</p></section>'
				. '<section><h2>گون با ماست و میوه</h2><p>چند قاشق ماست ساده را در کاسه بریزید و چند برش گلابی کنارش بگذارید. کمی عسل گون روی ماست بریزید و همه را از اول هم نزنید. این‌طوری می‌توانید مقدار شیرینی هر قاشق را خودتان انتخاب کنید.</p></section>'
				. '<a class="textlink" href="' . '{{product_astragalus}}' . '">دیدن عسل گون</a>',
		),
		array(
			'slug'     => 'honey-dressing',
			'title'    => 'سس عسل و لیمو برای یک کاسه سالاد',
			'category' => 'kitchen',
			'image'    => 'stage2',
			'excerpt'  => 'یک شیشهٔ کوچکِ دردار بردارید. برای دو نفر، سس را همان‌جا مخلوط کنید و با یک برگ از خود سالاد بچشید.',
			'content'  => '<section><h2>مواد لازم برای دو نفر</h2><p>دو قاشق غذاخوری روغن زیتون، یک قاشق غذاخوری آب‌لیموی تازه، یک قاشق چای‌خوری عسل و کمی نمک آماده کنید. اگر طعم تندتری دوست دارید، نصف قاشق چای‌خوری خردل هم کنار بگذارید.</p></section>'
				. '<section><h2>اول عسل و آب‌لیمو</h2><p>عسل، نمک و آب‌لیمو را در شیشه هم بزنید تا عسل از ته آن جدا شود. خردل را در همین مرحله اضافه کنید. بعد روغن زیتون را بریزید، در شیشه را محکم ببندید و تکان دهید تا سس یکدست شود.</p></section>'
				. '<section><h2>طعم را روی یک برگ تنظیم کنید</h2><p>گوشهٔ یک برگ کاهو را به سس آغشته کنید و بچشید. اگر شیرینی غالب است، چند قطره آب‌لیمو اضافه کنید. سس را درست پیش از سرو، کم‌کم روی سالاد بریزید. برای شروع، عسل گون طعم ملایم‌تری به این ترکیب می‌دهد.</p></section>'
				. '<a class="textlink" href="' . '{{product_astragalus}}' . '">مشاهدهٔ عسل پیشنهادی</a>',
		),
	);
}

/**
 * Post categories for the demo.
 *
 * @return array<string,string>
 */
function shahd_demo_post_categories() {
	return array(
		'tasting' => 'راهنمای چشیدن',
		'table'   => 'سر سفره',
		'kitchen' => 'دستور آشپزخانه',
	);
}

/**
 * About page content.
 *
 * @param int $journey_id Journey page ID.
 * @param int $contact_id Contact page ID.
 * @return string
 */
function shahd_demo_about_content( $journey_id, $contact_id ) {
	$journey_url = get_permalink( $journey_id );
	$contact_url = get_permalink( $contact_id );

	return '<section><h2>از گل شروع می‌کنیم</h2>'
		. '<p>وقتی دو شیشه عسل کنار هم روی سفره‌اند، رنگشان اولین چیزی است که به چشم می‌آید. ما در شهد هستی دوست داریم از سؤال دیگری شروع کنیم. عطر کدام شیشه را بیشتر دوست دارید؟</p>'
		. '<p>در «مسیر تولید» با تصویرسازی، چهار لحظه از سفر عسل را کنار هم گذاشته‌ایم. با اسکرول از شکوفه‌ها به شان مومی، برداشت و در آخر به شیشه می‌رسید.</p>'
		. '<p class="about-link"><a class="textlink" href="' . esc_url( $journey_url ) . '">از شکوفه تا شیشه</a></p></section>'
		. '<section><h2>عسل برای سفرهٔ شما</h2>'
		. '<p>شاید یک عسل گلی برای نان و پنیر بخواهید، یا دنبال طعمی ملایم باشید که کنار ماست خوب بنشیند. برای همین کنار هر شیشه، طعم، وزن و پیشنهاد سرو را می‌نویسیم تا انتخاب ساده‌تر شود.</p>'
		. '<p>در بلاگ، همین پیشنهادها را می‌بریم سر میز صبحانه و به آشپزخانه. اگر بین دو طعم مردد هستید، برایمان بنویسید معمولاً عسل را با چه چیزی می‌خورید.</p>'
		. '<p class="about-link"><a class="textlink" href="' . esc_url( $contact_url ) . '">گفت‌وگو با شهد هستی</a></p></section>';
}

/**
 * Import or reuse the five theme images.
 *
 * @param string $key Asset key.
 * @return int Attachment ID.
 */
function shahd_demo_import_media( $key ) {
	$assets = shahd_demo_assets();
	if ( ! isset( $assets[ $key ] ) ) {
		return 0;
	}

	$asset = $assets[ $key ];

	$existing = (int) get_option( 'shahd_demo_media_' . $key );
	if ( $existing && get_post( $existing ) ) {
		update_post_meta( $existing, '_shahd_demo_asset', $key );
		return $existing;
	}

	$legacy = (int) get_option( 'shahd_media_' . $key );
	if ( $legacy && get_post( $legacy ) ) {
		update_option( 'shahd_demo_media_' . $key, $legacy, false );
		update_post_meta( $legacy, '_shahd_demo_asset', $key );
		return $legacy;
	}

	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_shahd_demo_asset',
			'meta_value'     => $key,
		)
	);
	if ( $found ) {
		update_option( 'shahd_demo_media_' . $key, (int) $found[0], false );
		return (int) $found[0];
	}

	// Match an already imported file by name (e.g. after a manual seed).
	global $wpdb;
	$filename = basename( $asset['file'] );
	$by_file  = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1",
			'%' . $wpdb->esc_like( $filename )
		)
	);
	if ( $by_file && 'attachment' === get_post_type( (int) $by_file ) ) {
		update_option( 'shahd_demo_media_' . $key, (int) $by_file, false );
		update_post_meta( (int) $by_file, '_shahd_demo_asset', $key );
		return (int) $by_file;
	}

	$path = get_template_directory() . '/assets/img/' . $asset['file'];
	if ( ! file_exists( $path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload = wp_upload_bits( $asset['file'], null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$filetype   = wp_check_filetype( $upload['file'] );
	$attachment = array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => $asset['title'],
		'post_content'   => '',
		'post_status'    => 'inherit',
	);
	$attachment_id = wp_insert_attachment( $attachment, $upload['file'] );
	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	if ( ! is_wp_error( $metadata ) && $metadata ) {
		wp_update_attachment_metadata( $attachment_id, $metadata );
	}
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $asset['alt'] );
	update_post_meta( $attachment_id, '_shahd_demo_asset', $key );
	update_option( 'shahd_demo_media_' . $key, $attachment_id, false );

	return (int) $attachment_id;
}

/**
 * Get or create a term.
 *
 * @param string $name Taxonomy term name.
 * @param string $taxonomy Taxonomy.
 * @param string $slug Slug.
 * @return int
 */
function shahd_demo_term( $name, $taxonomy, $slug ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term && ! is_wp_error( $term ) ) {
		update_term_meta( $term->term_id, '_shahd_demo', 1 );
		return (int) $term->term_id;
	}

	$created = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	if ( is_wp_error( $created ) ) {
		return 0;
	}
	update_term_meta( $created['term_id'], '_shahd_demo', 1 );
	return (int) $created['term_id'];
}

/**
 * Import one demo product.
 *
 * @param array $row       Product data.
 * @param int   $cat_id    Product category ID.
 * @param int   $image_id  Main image ID.
 * @param int   $gallery_id Gallery image ID.
 * @return int Product ID.
 */
function shahd_demo_import_product( $row, $cat_id, $image_id, $gallery_id ) {
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) || ! class_exists( 'WC_Product_Simple' ) ) {
		return 0;
	}

	$existing_id = (int) wc_get_product_id_by_sku( $row['sku'] );
	$is_demo     = $existing_id ? (bool) get_post_meta( $existing_id, '_shahd_demo', true ) : false;

	if ( $existing_id && ! $is_demo ) {
		$product = new WC_Product_Simple( $existing_id );
		if ( $cat_id ) {
			$product->set_category_ids( array( $cat_id ) );
		}
		if ( $image_id && ! $product->get_image_id() ) {
			$product->set_image_id( $image_id );
		}
		if ( $gallery_id && ! $product->get_gallery_image_ids() ) {
			$product->set_gallery_image_ids( array( $gallery_id ) );
		}
		$product->save();
		update_post_meta( $product->get_id(), '_shahd_demo', 'product' );
		return (int) $product->get_id();
	}

	$product = $existing_id ? new WC_Product_Simple( $existing_id ) : new WC_Product_Simple();

	$product->set_name( $row['name'] );
	$product->set_slug( $row['slug'] );
	$product->set_sku( $row['sku'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_description( $row['description'] );
	$product->set_short_description( $row['excerpt'] );
	$product->set_regular_price( $row['price'] );
	$product->set_price( $row['price'] );
	$product->set_manage_stock( false );
	$product->set_stock_status( 'instock' );
	$product->set_menu_order( $row['order'] );
	if ( $cat_id ) {
		$product->set_category_ids( array( $cat_id ) );
	}
	if ( $image_id ) {
		$product->set_image_id( $image_id );
	}
	if ( $gallery_id ) {
		$product->set_gallery_image_ids( array( $gallery_id ) );
	}

	$attributes = array();
	foreach ( array( 'طعم و رایحه' => $row['flavor'], 'وزن خالص' => $row['weight'], 'پیشنهاد سرو' => $row['serve'] ) as $label => $value ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_id( 0 );
		$attribute->set_name( $label );
		$attribute->set_options( array( $value ) );
		$attribute->set_position( count( $attributes ) );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$attributes[] = $attribute;
	}
	$product->set_attributes( $attributes );
	$product->save();

	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients( $product->get_id() );
	}
	update_post_meta( $product->get_id(), '_shahd_demo', 'product' );

	return (int) $product->get_id();
}

/**
 * Import one demo post.
 *
 * @param array $row    Post data.
 * @param int   $cat_id Category ID.
 * @param int   $image  Featured image ID.
 * @param int   $index  Index for demo date.
 * @return int
 */
function shahd_demo_import_post( $row, $cat_id, $image, $index ) {
	$existing = get_page_by_path( $row['slug'], OBJECT, 'post' );
	$is_demo  = $existing ? (bool) get_post_meta( $existing->ID, '_shahd_demo', true ) : false;

	if ( $existing && ! $is_demo ) {
		// Preserve an existing post with the same slug; only fill missing pieces.
		$post_id = $existing->ID;
		if ( $cat_id ) {
			wp_set_post_categories( $post_id, array( $cat_id ) );
		}
		if ( $image && ! has_post_thumbnail( $post_id ) ) {
			set_post_thumbnail( $post_id, $image );
		}
		update_post_meta( $post_id, '_shahd_demo', 'post' );
		return (int) $post_id;
	}

	$date = wp_date( 'Y-m-d H:i:s', time() - ( 2 + ( $index * 8 ) ) * DAY_IN_SECONDS );

	$product_url = '';
	if ( function_exists( 'wc_get_product_id_by_sku' ) ) {
		$gon_id = (int) wc_get_product_id_by_sku( 'SK-GON' );
		if ( $gon_id ) {
			$product_url = get_permalink( $gon_id );
		}
	}
	$content = str_replace(
		'{{product_astragalus}}',
		$product_url ? esc_url( $product_url ) : esc_url( home_url( '/product/astragalus/' ) ),
		$row['content']
	);

	$data = array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => $row['title'],
		'post_name'    => $row['slug'],
		'post_excerpt' => $row['excerpt'],
		'post_content' => $content,
		'post_date'    => $date,
		'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
	}
	$post_id = wp_insert_post( $data, true );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 0;
	}
	if ( $cat_id ) {
		wp_set_post_categories( $post_id, array( $cat_id ) );
	}
	if ( $image ) {
		set_post_thumbnail( $post_id, $image );
	}
	update_post_meta( $post_id, '_shahd_demo', 'post' );

	return (int) $post_id;
}

/**
 * Import one demo page.
 *
 * @param array $row Page data.
 * @return int
 */
function shahd_demo_import_page( $row ) {
	$existing = get_page_by_path( $row['slug'] );
	$is_demo  = $existing ? (bool) get_post_meta( $existing->ID, '_shahd_demo', true ) : false;

	if ( $existing && ! $is_demo ) {
		$page_id = $existing->ID;
		$template = get_post_meta( $page_id, '_wp_page_template', true );
		if ( ! empty( $row['template'] ) && ( ! $template || 'default' === $template ) ) {
			update_post_meta( $page_id, '_wp_page_template', $row['template'] );
		}
		if ( empty( $existing->post_excerpt ) && ! empty( $row['excerpt'] ) ) {
			wp_update_post(
				array(
					'ID'           => $page_id,
					'post_excerpt' => $row['excerpt'],
				)
			);
		}
		if ( empty( trim( $existing->post_content ) ) && ! empty( $row['content'] ) ) {
			wp_update_post(
				array(
					'ID'           => $page_id,
					'post_content' => $row['content'],
				)
			);
		}
		update_post_meta( $page_id, '_shahd_demo', 'page' );
		return (int) $page_id;
	}

	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $row['title'],
		'post_name'    => $row['slug'],
		'post_content' => isset( $row['content'] ) ? $row['content'] : '',
		'post_excerpt' => isset( $row['excerpt'] ) ? $row['excerpt'] : '',
		'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
	}
	$page_id = wp_insert_post( $data, true );
	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return 0;
	}
	if ( ! empty( $row['template'] ) ) {
		update_post_meta( $page_id, '_wp_page_template', $row['template'] );
	}
	update_post_meta( $page_id, '_shahd_demo', 'page' );

	return (int) $page_id;
}

/**
 * Ensure WooCommerce pages exist and use the theme's shortcodes.
 *
 * @return array Page IDs.
 */
function shahd_demo_ensure_woo_pages() {
	$ids = array();

	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return $ids;
	}

	// Shop page.
	$shop_id = (int) wc_get_page_id( 'shop' );
	if ( $shop_id <= 0 ) {
		$shop_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'فروشگاه عسل',
				'post_name'   => 'shop',
			)
		);
		if ( is_wp_error( $shop_id ) || ! $shop_id ) {
			$shop_id = 0;
		} else {
			update_option( 'woocommerce_shop_page_id', $shop_id );
		}
	}
	if ( $shop_id > 0 ) {
		$ids['shop'] = (int) $shop_id;
		$title       = get_the_title( $shop_id );
		if ( in_array( $title, array( 'Shop', '' ), true ) ) {
			wp_update_post(
				array(
					'ID'         => $shop_id,
					'post_title' => 'فروشگاه عسل',
				)
			);
		}
		wp_update_post(
			array(
				'ID'           => $shop_id,
				'post_excerpt' => 'عطر گل‌های کوهستان را دوست دارید یا طعم گیاهی آویشن را؟ از میان عسل‌های شهد هستی، طعم دلخواهتان را پیدا کنید.',
			)
		);
	}

	$pages = array(
		'cart'     => array(
			'title'   => 'سبد خرید',
			'slug'    => 'cart',
			'content' => '[woocommerce_cart]',
		),
		'checkout' => array(
			'title'   => 'تکمیل سفارش',
			'slug'    => 'checkout',
			'content' => '[woocommerce_checkout]',
		),
		'myaccount' => array(
			'title'   => 'حساب کاربری',
			'slug'    => 'my-account',
			'content' => '[woocommerce_my_account]',
		),
	);
	foreach ( $pages as $key => $data ) {
		$page_id = (int) wc_get_page_id( $key );
		if ( $page_id <= 0 ) {
			$page_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $data['title'],
					'post_name'   => $data['slug'],
				)
			);
			if ( ! is_wp_error( $page_id ) && $page_id ) {
				update_option( 'woocommerce_' . $key . '_page_id', $page_id );
			}
		}
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}
		$ids[ $key ] = (int) $page_id;
		$content     = (string) get_post_field( 'post_content', $page_id );
		if ( '' === trim( $content ) || false !== strpos( $content, 'wp:woocommerce' ) ) {
			wp_update_post(
				array(
					'ID'           => $page_id,
					'post_content' => $data['content'],
				)
			);
		}
		$title = get_the_title( $page_id );
		if ( in_array( $title, array( 'Cart', 'Checkout', 'My account', '' ), true ) ) {
			wp_update_post(
				array(
					'ID'         => $page_id,
					'post_title' => $data['title'],
				)
			);
		}
	}

	return $ids;
}

/**
 * Create demo menus only when the theme locations are empty.
 *
 * @param array $page_ids Page IDs keyed by slug/role.
 * @return int Number of menus set up.
 */
function shahd_demo_setup_menus( $page_ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$changed   = 0;

	$primary_items = array(
		array( 'title' => 'فروشگاه', 'id' => isset( $page_ids['shop'] ) ? $page_ids['shop'] : 0 ),
		array( 'title' => 'مسیر تولید', 'id' => isset( $page_ids['journey'] ) ? $page_ids['journey'] : 0 ),
		array( 'title' => 'بلاگ', 'id' => isset( $page_ids['blog'] ) ? $page_ids['blog'] : 0 ),
		array( 'title' => 'دربارهٔ ما', 'id' => isset( $page_ids['about'] ) ? $page_ids['about'] : 0 ),
		array( 'title' => 'تماس با ما', 'id' => isset( $page_ids['contact'] ) ? $page_ids['contact'] : 0 ),
	);

	$footer_items = $primary_items;

	$menus = array(
		'primary' => array(
			'name'  => 'منوی اصلی',
			'items' => $primary_items,
		),
		'footer'  => array(
			'name'  => 'منوی پایین صفحه',
			'items' => $footer_items,
		),
	);

	foreach ( $menus as $location => $menu_data ) {
		if ( ! empty( $locations[ $location ] ) ) {
			continue;
		}

		$menu    = wp_get_nav_menu_object( $menu_data['name'] );
		$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_data['name'] );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			continue;
		}

		$existing_items = wp_get_nav_menu_items( $menu_id );
		$existing_pages = array();
		if ( $existing_items ) {
			foreach ( $existing_items as $item ) {
				if ( 'post_type' === $item->type && 'page' === $item->object ) {
					$existing_pages[] = (int) $item->object_id;
				}
			}
		}

		$position = 1;
		foreach ( $menu_data['items'] as $item ) {
			if ( ! $item['id'] || in_array( (int) $item['id'], $existing_pages, true ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $item['title'],
					'menu-item-object-id' => (int) $item['id'],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position,
				)
			);
			$position++;
		}

		$locations[ $location ] = $menu_id;
		$changed++;
	}

	if ( $changed ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	return $changed;
}

/**
 * Apply demo store settings.
 *
 * @return bool
 */
function shahd_demo_apply_store_settings() {
	update_option( 'woocommerce_currency', 'IRT' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_price_thousand_sep', '٬' );
	update_option( 'woocommerce_price_decimal_sep', '٫' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_default_country', 'IR:THR' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'IR' ) );
	update_option( 'woocommerce_ship_to_countries', 'specific' );
	update_option( 'woocommerce_specific_ship_to_countries', array( 'IR' ) );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_enable_coupons', 'no' );
	update_option( 'woocommerce_enable_reviews', 'no' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_ajax_add_to_cart', 'no' );
	update_option( 'woocommerce_cart_redirect_after_add', 'no' );
	update_option( 'woocommerce_store_city', 'تهران' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'timezone_string', 'Asia/Tehran' );
	update_option( 'date_format', 'j F Y' );

	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'      => 'yes',
			'title'        => 'پرداخت در محل',
			'description'  => 'مبلغ سفارش را هنگام تحویل، نقدی پرداخت می‌کنید.',
			'instructions' => 'لطفاً مبلغ سفارش را هنگام تحویل آماده کنید.',
		)
	);

	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		$zone_id = (int) get_option( 'shahd_demo_shipping_zone_id', 0 );
		if ( ! $zone_id ) {
			$zone_id = (int) get_option( 'shahd_shipping_zone_id', 0 );
		}
		$zone = $zone_id ? WC_Shipping_Zones::get_zone( $zone_id ) : false;
		if ( ! $zone ) {
			$zone = new WC_Shipping_Zone();
			$zone->set_zone_name( 'ایران' );
			$zone->add_location( 'IR', 'country' );
			$zone->save();
			$zone_id = $zone->get_id();
			update_option( 'shahd_demo_shipping_zone_id', $zone_id, false );
		}

		if ( $zone && ! $zone->get_shipping_methods() ) {
			$flat_id = $zone->add_shipping_method( 'flat_rate' );
			if ( $flat_id ) {
				update_option(
					'woocommerce_flat_rate_' . $flat_id . '_settings',
					array(
						'title'      => 'هزینه ارسال',
						'tax_status' => 'taxable',
						'cost'       => '45000',
					)
				);
			}
			$free_id = $zone->add_shipping_method( 'free_shipping' );
			if ( $free_id ) {
				update_option(
					'woocommerce_free_shipping_' . $free_id . '_settings',
					array(
						'title'      => 'ارسال رایگان',
						'requires'   => 'min_amount',
						'min_amount' => '2000000',
					)
				);
			}
		}
	}

	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	return true;
}

/**
 * Remove WordPress's untouched starter content so the demo blog is clean.
 */
function shahd_demo_remove_default_content() {
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 1 === (int) $hello->ID && 'Hello world!' === $hello->post_title && ! get_post_meta( $hello->ID, '_shahd_demo', true ) ) {
		wp_delete_post( $hello->ID, true );
	}

	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && 'Sample Page' === $sample->post_title && ! get_post_meta( $sample->ID, '_shahd_demo', true ) ) {
		wp_delete_post( $sample->ID, true );
	}
}

/**
 * Run the demo import.
 *
 * @param bool $apply_settings Apply store settings.
 * @param bool $set_identity   Set site title and tagline.
 * @return array|WP_Error
 */
function shahd_demo_import( $apply_settings = true, $set_identity = true ) {
	if ( ! shahd_woo_active() ) {
		return new WP_Error( 'shahd_demo_woo', 'برای افزودن محصولات دمو ابتدا ووکامرس را نصب و فعال کنید.' );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 );
	}
	wp_raise_memory_limit( 'admin' );

	if ( $apply_settings && '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	$stats    = array(
		'media'   => 0,
		'products' => 0,
		'posts'   => 0,
		'pages'   => 0,
		'menus'   => 0,
	);
	$warnings = array();

	$media = array();
	foreach ( array_keys( shahd_demo_assets() ) as $key ) {
		$id = shahd_demo_import_media( $key );
		if ( $id ) {
			$media[ $key ] = $id;
			$stats['media']++;
		} else {
			$warnings[] = 'تصویر ' . $key . ' وارد نشد.';
		}
	}

	$product_cat = shahd_demo_term( 'عسل کوهستان', 'product_cat', 'honey' );
	foreach ( shahd_demo_products_data() as $row ) {
		$id = shahd_demo_import_product(
			$row,
			$product_cat,
			isset( $media['stage3'] ) ? $media['stage3'] : 0,
			isset( $media['mountain'] ) ? $media['mountain'] : 0
		);
		if ( $id ) {
			$stats['products']++;
		}
	}

	$category_ids = array();
	foreach ( shahd_demo_post_categories() as $slug => $name ) {
		$category_ids[ $slug ] = shahd_demo_term( $name, 'category', $slug );
	}
	foreach ( shahd_demo_posts_data() as $index => $row ) {
		$id = shahd_demo_import_post(
			$row,
			isset( $category_ids[ $row['category'] ] ) ? $category_ids[ $row['category'] ] : 0,
			isset( $media[ $row['image'] ] ) ? $media[ $row['image'] ] : 0,
			$index
		);
		if ( $id ) {
			$stats['posts']++;
		}
	}

	$journey_id = shahd_demo_import_page(
		array(
			'slug'     => 'journey',
			'title'    => 'مسیر تولید',
			'excerpt'  => 'از شکوفه تا شیشه؛ چهار مرحلهٔ مسیر تولید عسل کوهستان.',
			'template' => 'page-templates/journey.php',
		)
	);
	$contact_id = shahd_demo_import_page(
		array(
			'slug'     => 'contact',
			'title'    => 'تماس با ما',
			'excerpt'  => 'بین دو عسل مردد هستید یا دربارهٔ یکی از مطالب سؤالی دارید؟ برای شهد هستی بنویسید.',
			'template' => 'page-templates/contact.php',
		)
	);
	$about_id = shahd_demo_import_page(
		array(
			'slug'     => 'about',
			'title'    => 'دربارهٔ شهد هستی',
			'excerpt'  => 'برای ما، شناخت یک عسل از شناخت گل‌هایش شروع می‌شود.',
			'template' => 'page-templates/about.php',
			'content'  => shahd_demo_about_content( $journey_id, $contact_id ),
		)
	);
	$home_id = shahd_demo_import_page(
		array(
			'slug'  => 'home',
			'title' => 'خانه',
		)
	);
	$blog_id = shahd_demo_import_page(
		array(
			'slug'    => 'blog',
			'title'   => 'بلاگ شهد هستی',
			'excerpt' => 'یادداشت‌هایی برای چشیدن، انتخاب کردن و آشپزی با عسل.',
		)
	);

	$woo_pages = shahd_demo_ensure_woo_pages();
	$page_ids  = array(
		'journey' => $journey_id,
		'contact' => $contact_id,
		'about'   => $about_id,
		'home'    => $home_id,
		'blog'    => $blog_id,
		'shop'    => isset( $woo_pages['shop'] ) ? $woo_pages['shop'] : 0,
	);
	$stats['pages'] = count( array_filter( array( $journey_id, $contact_id, $about_id, $home_id, $blog_id ) ) );

	$stats['menus'] = shahd_demo_setup_menus( $page_ids );

	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $blog_id ) {
		update_option( 'page_for_posts', $blog_id );
	}

	if ( $apply_settings ) {
		shahd_demo_apply_store_settings();
	}

	if ( $set_identity ) {
		update_option( 'blogname', 'شهد هستی' );
		update_option( 'blogdescription', 'عسل طبیعی کوهستان' );
	}

	flush_rewrite_rules();

	if ( $set_identity ) {
		update_option( 'blogname', 'شهد هستی' );
		update_option( 'blogdescription', 'عسل طبیعی کوهستان' );
	}

	shahd_demo_remove_default_content();

	update_option( 'shahd_demo_imported', time(), false );

	return array(
		'stats'    => $stats,
		'warnings' => $warnings,
	);
}

/**
 * Register the demo screen.
 */
function shahd_demo_admin_menu() {
	add_theme_page(
		'محتوای دمو شهد هستی',
		'محتوای دمو',
		'manage_options',
		SHAHD_DEMO_PAGE,
		'shahd_demo_render_page'
	);
}
add_action( 'admin_menu', 'shahd_demo_admin_menu' );

/**
 * Add a quick link under the active theme.
 *
 * @param array $links Links.
 * @return array
 */
function shahd_demo_theme_action_link( $links ) {
	$links['shahd_demo'] = '<a href="' . esc_url( admin_url( 'themes.php?page=' . SHAHD_DEMO_PAGE ) ) . '">محتوای دمو</a>';
	return $links;
}
add_filter( 'theme_action_links_' . get_template(), 'shahd_demo_theme_action_link' );

/**
 * Load demo screen styles.
 */
function shahd_demo_admin_assets() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	if ( SHAHD_DEMO_PAGE !== $page ) {
		return;
	}
	$file = SHAHD_DIR . '/assets/css/admin-demo.css';
	wp_enqueue_style(
		'shahd-admin-demo',
		SHAHD_URI . '/assets/css/admin-demo.css',
		array(),
		file_exists( $file ) ? filemtime( $file ) : SHAHD_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'shahd_demo_admin_assets' );

/**
 * Handle the one-click import.
 */
function shahd_demo_handle_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}
	check_admin_referer( 'shahd_demo_import' );

	$apply_settings = ! empty( $_POST['apply_settings'] );
	$set_identity   = ! empty( $_POST['set_identity'] );

	try {
		$result = shahd_demo_import( $apply_settings, $set_identity );
	} catch ( Throwable $error ) {
		$result = new WP_Error( 'shahd_demo_exception', 'اجرای دمو با خطا متوقف شد: ' . $error->getMessage() );
	}
	if ( is_wp_error( $result ) ) {
		set_transient(
			'shahd_demo_result_' . get_current_user_id(),
			array(
				'type'    => 'error',
				'message' => $result->get_error_message(),
			),
			120
		);
	} else {
		$stats   = $result['stats'];
		$message = sprintf(
			'محتوای دمو با موفقیت اضافه شد: %s تصویر، %s محصول، %s نوشته و %s برگه.',
			number_format_i18n( $stats['media'] ),
			number_format_i18n( $stats['products'] ),
			number_format_i18n( $stats['posts'] ),
			number_format_i18n( $stats['pages'] )
		);
		if ( ! empty( $stats['menus'] ) ) {
			$message .= ' ' . number_format_i18n( $stats['menus'] ) . ' منو ایجاد یا تنظیم شد.';
		} else {
			$message .= ' منوها از قبل تنظیم شده بودند.';
		}
		if ( ! empty( $result['warnings'] ) ) {
			$message .= ' هشدارها: ' . implode( ' ', $result['warnings'] );
		}
		set_transient(
			'shahd_demo_result_' . get_current_user_id(),
			array(
				'type'    => empty( $result['warnings'] ) ? 'success' : 'warning',
				'message' => $message,
			),
			180
		);
	}

	wp_safe_redirect( admin_url( 'themes.php?page=' . SHAHD_DEMO_PAGE ) );
	exit;
}
add_action( 'admin_post_shahd_demo_import', 'shahd_demo_handle_import' );

/**
 * Render the demo screen.
 */
function shahd_demo_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}

	$result = get_transient( 'shahd_demo_result_' . get_current_user_id() );
	if ( $result ) {
		delete_transient( 'shahd_demo_result_' . get_current_user_id() );
	}

	$imported  = (int) get_option( 'shahd_demo_imported', 0 );
	$woo_active = shahd_woo_active();
	$shop_url  = $woo_active ? shahd_shop_url() : home_url( '/' );
	$home_url  = home_url( '/' );
	?>
	<div class="wrap shahd-demo-wrap">
		<h1>محتوای دمو شهد هستی</h1>
		<p class="shahd-demo-intro">با یک کلیک، محتوای نمونهٔ قالب شامل محصولات، دسته‌بندی‌ها، نوشته‌ها، برگه‌ها، تصاویر، منوها و تنظیمات فروشگاه به سایت اضافه می‌شود. اگر این محتوا از قبل وجود داشته باشد، دوباره ساخته نمی‌شود و فقط موارد ناقص تکمیل می‌شوند.</p>

		<?php if ( $result ) : ?>
			<div class="notice notice-<?php echo esc_attr( $result['type'] ); ?> is-dismissible"><p><?php echo esc_html( $result['message'] ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $woo_active ) : ?>
			<div class="notice notice-error"><p>ووکامرس فعال نیست. برای افزودن محصولات دمو ابتدا ووکامرس را نصب و فعال کنید.</p></div>
		<?php endif; ?>

		<div class="shahd-demo-card">
			<div class="shahd-demo-head">
				<div>
					<h2>وضعیت محتوای دمو</h2>
					<?php if ( $imported ) : ?>
						<p class="shahd-demo-muted">آخرین اجرا: <?php echo esc_html( wp_date( 'Y/m/d H:i', $imported ) ); ?></p>
					<?php else : ?>
						<p class="shahd-demo-muted">هنوز محتوای دمو اضافه نشده است.</p>
					<?php endif; ?>
				</div>
				<span class="shahd-demo-badge <?php echo $imported ? 'is-done' : 'is-ready'; ?>">
					<?php echo $imported ? 'نصب شده' : 'آمادهٔ نصب'; ?>
				</span>
			</div>

			<ul class="shahd-demo-list">
				<li><strong>۳ محصول</strong> با قیمت، مشخصات، تصویر و دسته‌بندی</li>
				<li><strong>۳ نوشتهٔ بلاگ</strong> با دسته‌بندی، تصویر شاخص و محتوای کامل</li>
				<li><strong>۵ برگه</strong> شامل خانه، مسیر تولید، دربارهٔ ما، تماس با ما و بلاگ</li>
				<li><strong>۵ تصویر</strong> قالب و <strong>۴ دسته‌بندی</strong></li>
				<li><strong>منوهای اصلی و پایین صفحه</strong> و اتصال به صفحات</li>
				<li><strong>تنظیمات فروشگاه</strong>: تومان، ارسال به ایران، پرداخت در محل و ارسال رایگان بالای ۲ میلیون تومان</li>
			</ul>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="shahd-demo-form">
				<input type="hidden" name="action" value="shahd_demo_import">
				<?php wp_nonce_field( 'shahd_demo_import' ); ?>

				<label class="shahd-demo-check">
					<input type="checkbox" name="apply_settings" value="1" checked>
					تنظیمات فروشگاه نمونه (تومان، ارسال، پرداخت در محل) اعمال شود
				</label>
				<label class="shahd-demo-check">
					<input type="checkbox" name="set_identity" value="1" checked>
					نام سایت به «شهد هستی» و توضیح کوتاه به «عسل طبیعی کوهستان» تغییر کند
				</label>

				<p class="shahd-demo-warning">این عملیات صفحهٔ اصلی و صفحهٔ نوشته‌ها را تنظیم می‌کند. پیش از اجرا در سایت فعال، از محتوا و تنظیمات پشتیبان بگیرید.</p>

				<div class="shahd-demo-actions">
					<button type="submit" class="button button-primary button-hero" <?php disabled( ! $woo_active ); ?>>افزودن محتوای دمو</button>
					<a class="button" href="<?php echo esc_url( $home_url ); ?>" target="_blank" rel="noopener noreferrer">مشاهده سایت</a>
					<a class="button" href="<?php echo esc_url( $shop_url ); ?>" target="_blank" rel="noopener noreferrer">مشاهده فروشگاه</a>
				</div>
			</form>
		</div>

		<div class="shahd-demo-card shahd-demo-help">
			<h2>بعد از نصب چه اتفاقی می‌افتد؟</h2>
			<p>محصولات و نوشته‌ها در پیشخوان قابل ویرایش هستند. اگر دوباره این دکمه را بزنید، موارد تکراری ساخته نمی‌شوند و فقط موارد ناقص تکمیل می‌شوند. برای تغییر متن‌های ثابت صفحهٔ اصلی، فایل <code>front-page.php</code> و برای مراحل مسیر تولید، فایل <code>functions.php</code> را ویرایش کنید.</p>
		</div>
	</div>
	<?php
}
