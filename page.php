<?php
/**
 * Standard page (shop policies, cart, checkout, account).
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
		?>
		<div class="page-head">
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
		<article <?php post_class( 'page-content' ); ?>>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
