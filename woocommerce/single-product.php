<?php
/**
 * Single product.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<main id="main" class="inner">
	<?php shahd_breadcrumb(); ?>
	<?php shahd_print_notices(); ?>
	<?php
	while ( have_posts() ) :
		the_post();
		global $product;
		if ( ! $product instanceof WC_Product ) {
			$product = wc_get_product( get_the_ID() );
		}

		$specs       = shahd_get_product_specs( $product );
		$image_ids   = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
		$family      = shahd_card_family( $product );
		$description = $product->get_description();
		?>
		<div class="detail-grid">
			<section class="gallery <?php echo esc_attr( $family ); ?>" aria-label="گالری محصول">
				<div class="gallery-stage">
					<?php if ( $image_ids ) : ?>
						<?php foreach ( $image_ids as $index => $image_id ) : ?>
							<?php
							$is_first = 0 === $index;
							$alt      = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
							echo wp_get_attachment_image(
								$image_id,
								'large',
								false,
								array(
									'class'       => 'gallery-image' . ( $is_first ? ' visible' : ' landscape-shot' ),
									'alt'         => $alt ? $alt : $product->get_name(),
									'aria-hidden' => $is_first ? 'false' : 'true',
									'sizes'       => '(max-width: 760px) 90vw, 50vw',
									'loading'     => $is_first ? 'eager' : 'lazy',
									'fetchpriority' => $is_first ? 'high' : 'auto',
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						<?php endforeach; ?>
					<?php else : ?>
						<img class="gallery-image visible" src="<?php echo esc_url( shahd_asset( 'img/stage-3.webp' ) ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>">
					<?php endif; ?>
				</div>
				<?php if ( count( $image_ids ) > 1 ) : ?>
					<div class="gallery-controls" aria-label="انتخاب تصویر">
						<?php foreach ( $image_ids as $index => $image_id ) : ?>
							<button type="button" data-photo="<?php echo esc_attr( $index ); ?>" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>">
								<?php echo wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php echo esc_html( 0 === $index ? 'شیشهٔ عسل' : 'در کوهستان' ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</section>

			<div class="detail-copy">
				<p class="eyebrow"><i></i>عسل کوهستان</p>
				<h1><?php the_title(); ?></h1>
				<?php if ( $product->get_short_description() ) : ?>
					<p class="lead"><?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?></p>
				<?php endif; ?>

				<?php if ( $specs ) : ?>
					<dl class="spec">
						<?php foreach ( $specs as $label => $value ) : ?>
							<div>
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd><?php echo esc_html( $value ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<div class="purchase">
					<strong><?php echo wp_kses_post( $product->get_price_html() ); ?></strong>
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>
			</div>
		</div>

		<?php if ( $description ) : ?>
			<div class="prose product-description">
				<?php echo apply_filters( 'the_content', $description ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>

		<?php
		$related = shahd_related_products( $product );
		if ( $related ) :
			?>
			<section class="related">
				<div class="catalog-head">
					<h2>طعم‌های دیگر شهد هستی</h2>
					<a class="textlink" href="<?php echo esc_url( shahd_shop_url() ); ?>">همهٔ عسل‌ها</a>
				</div>
				<div class="products">
					<?php foreach ( $related as $related_product ) : ?>
						<?php shahd_product_card( $related_product ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer( 'shop' );
