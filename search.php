<?php
/**
 * Search results, presented like the journal.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="inner editorial">
	<?php shahd_breadcrumb(); ?>
	<?php
	get_template_part(
		'template-parts/journal-loop',
		null,
		array(
			'title'        => 'نتایج جست‌وجو',
			'description'  => sprintf( 'نتایج برای «%s»', get_search_query() ),
			'more_heading' => 'مطالب بیشتر',
		)
	);
	?>
</main>
<?php
get_footer();
