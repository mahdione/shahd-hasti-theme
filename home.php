<?php
/**
 * Blog index.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_id     = (int) get_option( 'page_for_posts' );
$title       = $page_id ? get_the_title( $page_id ) : 'بلاگ شهد هستی';
$description = $page_id ? get_post_field( 'post_excerpt', $page_id ) : '';
if ( ! $description ) {
	$description = 'یادداشت‌هایی برای چشیدن، انتخاب کردن و آشپزی با عسل.';
}
?>
<main id="main" class="inner editorial">
	<?php shahd_breadcrumb(); ?>
	<?php
	get_template_part(
		'template-parts/journal-loop',
		null,
		array(
			'title'       => $title,
			'description' => $description,
		)
	);
	?>
</main>
<?php
get_footer();
