<?php
/**
 * Template Name: دربارهٔ ما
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
		$intro = has_excerpt() ? get_the_excerpt() : 'برای ما، شناخت یک عسل از شناخت گل‌هایش شروع می‌شود.';
		?>
		<section class="about-cover">
			<img src="<?php echo esc_url( shahd_asset( 'img/mountain-1200.webp' ) ); ?>" srcset="<?php echo esc_attr( shahd_hero_srcset() ); ?>" sizes="100vw" width="1536" height="1024" alt="چشم‌انداز کوهستان و شیشهٔ شهد هستی" fetchpriority="high" decoding="async">
			<div>
				<h1><?php the_title(); ?></h1>
				<p><?php echo esc_html( $intro ); ?></p>
			</div>
		</section>
		<div class="about-columns">
			<?php the_content(); ?>
		</div>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
