<?php
/**
 * Single journal story.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="inner editorial">
	<?php shahd_breadcrumb(); ?>
	<?php
	while ( have_posts() ) :
		the_post();
		$categories = get_the_category();
		$related    = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 2,
				'post__not_in'        => array( get_the_ID() ),
				'category__in'        => wp_get_post_categories( get_the_ID() ),
				'ignore_sticky_posts' => true,
			)
		);
		if ( ! $related->have_posts() ) {
			$related = new WP_Query(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => 2,
					'post__not_in'        => array( get_the_ID() ),
					'ignore_sticky_posts' => true,
				)
			);
		}
		?>
		<article <?php post_class( 'single-story' ); ?>>
			<header class="story-heading">
				<div>
					<a class="category" href="<?php echo esc_url( shahd_blog_url() ); ?>">بلاگ شهد هستی</a>
					<?php if ( $categories ) : ?>
						<span class="category"> / <?php echo esc_html( $categories[0]->name ); ?></span>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
				<?php shahd_plate_image( get_the_ID(), 'large', '', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 760px) 100vw, 50vw' ) ); ?>
			</header>
			<div class="prose">
				<?php the_content(); ?>
				<a class="textlink" href="<?php echo esc_url( shahd_shop_url() ); ?>">مقایسهٔ عسل‌های فروشگاه</a>
			</div>
		</article>

		<?php if ( $related->have_posts() ) : ?>
			<section class="more-stories">
				<h2>مطالب مرتبط</h2>
				<div class="story-pair">
					<?php
					while ( $related->have_posts() ) {
						$related->the_post();
						get_template_part( 'template-parts/story-card' );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
