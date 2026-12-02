<?php
/**
 * 404.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="inner editorial">
	<?php shahd_breadcrumb(); ?>
	<div class="error-404">
		<div class="code" aria-hidden="true">۴۰۴</div>
		<h1>این صفحه در کوهستان پیدا نشد.</h1>
		<p>ممکن است نشانی را اشتباه نوشته باشید یا صفحه جابه‌جا شده باشد.</p>
		<a class="primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">بازگشت به خانه</a>
		<a class="primary" href="<?php echo esc_url( shahd_shop_url() ); ?>">مشاهدهٔ عسل‌ها</a>
	</div>
</main>
<?php
get_footer();
