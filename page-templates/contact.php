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
	$notice = 'لطفاً ایمیل و متن پیام را دوباره بررسی کنید.';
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
				<div class="plate"><img src="<?php echo esc_url( shahd_asset( 'img/stage-0.webp' ) ); ?>" alt="" loading="lazy"></div>
			</section>
			<form id="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<h2>پیام شما</h2>
				<input type="hidden" name="action" value="shahd_contact">
				<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
				<?php wp_nonce_field( 'shahd_contact', 'shahd_contact_nonce' ); ?>

				<label for="contact-name">نام <small>(اختیاری)</small></label>
				<input id="contact-name" name="name" autocomplete="given-name" maxlength="80">

				<label for="contact-email">ایمیل برای پاسخ</label>
				<input id="contact-email" name="email" type="email" dir="ltr" autocomplete="email" required maxlength="254">

				<label for="contact-subject">موضوع</label>
				<select name="subject" id="contact-subject" required>
					<?php foreach ( shahd_contact_subjects() as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>

				<label for="contact-body">متن پیام</label>
				<textarea id="contact-body" name="message" rows="5" required maxlength="3000"></textarea>

				<div class="hp-field" aria-hidden="true">
					<label for="contact-website">وب‌سایت</label>
					<input id="contact-website" name="website" tabindex="-1" autocomplete="off">
				</div>

				<p class="form-note">پیام و ایمیل شما فقط در اختیار تیم شهد هستی قرار می‌گیرد.</p>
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
