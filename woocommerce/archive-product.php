<?php
/**
 * Product archive (shop and taxonomy pages).
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$shop_id     = wc_get_page_id( 'shop' );
$is_shop     = is_shop();
$title       = $is_shop ? get_the_title( $shop_id ) : woocommerce_page_title( false );
$description = '';

if ( $is_shop ) {
	$description = get_post_field( 'post_excerpt', $shop_id );
	if ( ! $description ) {
		$description = get_post_field( 'post_content', $shop_id );
	}
} else {
	$description = term_description();
}

if ( ! $description ) {
	$description = 'عطر گل‌های کوهستان را دوست دارید یا طعم گیاهی آویشن را؟ از میان عسل‌های شهد هستی، طعم دلخواهتان را پیدا کنید.';
}
?>
<main id="main" class="inner">
	<?php shahd_breadcrumb(); ?>

	<section class="inner-mast">
		<div class="mast-copy">
			<p class="eyebrow"><i></i>شهد هستی</p>
			<h1><?php echo esc_html( $title ? $title : 'فروشگاه عسل' ); ?></h1>
			<p><?php echo wp_kses_post( wp_strip_all_tags( $description ) ); ?></p>
		</div>
		<div class="mast-art">
			<img src="<?php echo esc_url( shahd_asset( 'img/stage-0-480.webp' ) ); ?>" srcset="<?php echo esc_url( shahd_asset( 'img/stage-0-320.webp' ) ); ?> 320w, <?php echo esc_url( shahd_asset( 'img/stage-0-480.webp' ) ); ?> 480w, <?php echo esc_url( shahd_asset( 'img/stage-0.webp' ) ); ?> 627w" sizes="(max-width: 760px) 42vw, 245px" alt="" width="627" height="627" fetchpriority="high" decoding="async">
		</div>
	</section>

	<section class="catalog">
		<?php shahd_print_notices(); ?>
		<div class="catalog-head">
			<h2><?php echo esc_html( $is_shop ? 'همهٔ عسل‌ها' : $title ); ?> <small><?php echo esc_html( shahd_fa_digits( (int) $GLOBALS['wp_query']->found_posts ) ); ?> محصول</small></h2>
			<div class="shop-actions">
				<span>مرتب‌سازی</span>
				<?php woocommerce_catalog_ordering(); ?>
			</div>
		</div>

		<?php if ( woocommerce_product_loop() ) : ?>
			<div class="products">
				<?php
				while ( have_posts() ) {
					the_post();
					global $product;
					shahd_product_card( $product );
				}
				?>
			</div>
			<div class="pagination-wrap">
				<?php woocommerce_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<p>در این بخش محصولی پیدا نشد.</p>
				<a class="primary" href="<?php echo esc_url( shahd_shop_url() ); ?>">مشاهدهٔ همهٔ عسل‌ها</a>
			</div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer( 'shop' );
