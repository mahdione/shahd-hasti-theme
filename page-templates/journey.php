<?php
/**
 * Template Name: مسیر تولید
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<div class="inner"><?php shahd_breadcrumb(); ?></div>
	<?php get_template_part( 'template-parts/journey', null, array( 'heading_tag' => 'h1' ) ); ?>
	<div class="journey-end">
		<a class="primary" href="<?php echo esc_url( shahd_shop_url() ); ?>">انتخاب عسل از فروشگاه</a>
	</div>
</main>
<?php
get_footer();
