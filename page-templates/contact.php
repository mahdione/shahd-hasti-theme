<?php
/**
 * Template Name: تماس با ما
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$notice = '';
$class  = 'form-result';
if ( 'sent' === $status ) {
	$notice = 'پیام شما رسید. به‌زودی از شهد هستی پاسخ می‌گیرید.';
} elseif ( 'invalid' === $status ) {
	$notice = 'لطفاً نام، نام خانوادگی، شماره تماس و متن پیام را دوباره بررسی کنید.';
	$class .= ' error';
} elseif ( 'error' === $status ) {
	$notice = 'ارسال پیام انجام نشد. لطفاً دوباره تلاش کنید.';
	$class .= ' error';
}
?>
<main id="main" class="inner editorial">
	<?php shahd_breadcrumb(); ?>
	<?php
	while ( have_posts() ) :
		the_post();
		$intro = has_excerpt() ? get_the_excerpt() : 'بین دو عسل مردد هستید یا دربارهٔ یکی از مطالب سؤالی دارید؟ برای شهد هستی بنویسید.';
		?>
		<div class="contact-grid">
			<section class="contact-intro">
				<h1><?php the_title(); ?></h1>
				<p><?php echo esc_html( $intro ); ?></p>
				<div class="plate"><img src="<?php echo esc_url( shahd_asset( 'img/stage-0-480.webp' ) ); ?>" srcset="<?php echo esc_url( shahd_asset( 'img/stage-0-320.webp' ) ); ?> 320w, <?php echo esc_url( shahd_asset( 'img/stage-0-480.webp' ) ); ?> 480w, <?php echo esc_url( shahd_asset( 'img/stage-0.webp' ) ); ?> 627w" sizes="300px" alt="" width="627" height="627" loading="lazy" decoding="async"></div>
			</section>
			<form id="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<h2>پیام شما</h2>
				<input type="hidden" name="action" value="shahd_contact">
				<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
				<input type="hidden" name="page_url" value="<?php echo esc_url( get_permalink() ); ?>">
				<?php wp_nonce_field( 'shahd_contact', 'shahd_contact_nonce' ); ?>

				<div class="contact-name-row">
					<div>
						<label for="contact-full-name">نام و نام خانوادگی</label>
						<input id="contact-full-name" name="full_name" autocomplete="name" required maxlength="160">
					</div>
					<div>
						<label for="contact-phone">شماره تماس</label>
						<input id="contact-phone" name="phone" type="tel" dir="ltr" inputmode="tel" autocomplete="tel" required maxlength="30" placeholder="0912 123 4567">
					</div>
				</div>

				<label for="contact-body">پیغام</label>
				<textarea id="contact-body" name="message" rows="5" required maxlength="3000"></textarea>

				<div class="hp-field" aria-hidden="true">
					<label for="contact-website">وب‌سایت</label>
					<input id="contact-website" name="website" tabindex="-1" autocomplete="off">
				</div>

				<p class="form-note">پیام و شماره تماس شما فقط در اختیار تیم شهد هستی قرار می‌گیرد.</p>
				<button class="primary" type="submit">ارسال پیام</button>
				<p class="<?php echo esc_attr( $class ); ?>" role="status" tabindex="-1"><?php echo esc_html( $notice ); ?></p>
			</form>
		</div>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
