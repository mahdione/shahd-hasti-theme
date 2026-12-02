<?php
/**
 * Category, tag and other archives.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$description = wp_strip_all_tags( get_the_archive_description() );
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
			'title'        => wp_strip_all_tags( get_the_archive_title() ),
			'description'  => $description,
			'more_heading' => 'مطالب بیشتر',
		)
	);
	?>
</main>
<?php
get_footer();
