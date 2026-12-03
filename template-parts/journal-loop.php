<?php
/**
 * Journal listing: lead story plus a grid of the rest.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

$title        = isset( $args['title'] ) ? $args['title'] : 'بلاگ شهد هستی';
$description  = isset( $args['description'] ) ? $args['description'] : 'یادداشت‌هایی برای چشیدن، انتخاب کردن و آشپزی با عسل.';
$more_heading = isset( $args['more_heading'] ) ? $args['more_heading'] : 'از آشپزخانهٔ شهد هستی';
?>
<div class="journal-title">
	<h1><?php echo esc_html( $title ); ?></h1>
	<p><?php echo esc_html( $description ); ?></p>
</div>

<?php if ( have_posts() ) : ?>
	<?php
	the_post();
	$categories = get_the_category();
	?>
	<a class="cover-story" href="<?php the_permalink(); ?>">
		<?php shahd_plate_image( get_the_ID(), 'large', '', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 760px) 100vw, 55vw' ) ); ?>
		<div class="cover-copy">
			<span class="category"><?php echo esc_html( $categories ? $categories[0]->name : 'بلاگ شهد هستی' ); ?></span>
			<h2><?php the_title(); ?></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34, '…' ) ); ?></p>
			<span class="read-label">خواندن مطلب</span>
		</div>
	</a>

	<?php if ( have_posts() ) : ?>
		<section class="more-stories">
			<h2><?php echo esc_html( $more_heading ); ?></h2>
			<div class="story-pair">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/story-card' );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
<?php else : ?>
	<div class="empty-state">
		<p>هنوز مطلبی منتشر نشده است.</p>
		<a class="primary" href="<?php echo esc_url( shahd_shop_url() ); ?>">مشاهدهٔ عسل‌ها</a>
	</div>
<?php endif; ?>
