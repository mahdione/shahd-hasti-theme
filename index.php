<?php
/**
 * Fallback template.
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
			'title'       => is_home() ? 'بلاگ شهد هستی' : 'آخرین مطالب',
			'description' => 'یادداشت‌هایی برای چشیدن، انتخاب کردن و آشپزی با عسل.',
		)
	);
	?>
</main>
<?php
get_footer();
