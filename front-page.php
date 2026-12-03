<?php
/**
 * Front page: hero, featured honeys, journey story, latest journal posts.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$shop_url = shahd_shop_url();
$products = array();
if ( shahd_woo_active() ) {
	$products = wc_get_products(
		array(
			'limit'   => 3,
			'status'  => 'publish',
			'orderby' => 'menu_order',
			'order'   => 'ASC',
		)
	);
}

$latest_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	)
);
?>
<main id="main">
	<nav class="crumb screen-reader-text" aria-label="مسیر صفحه"><span aria-current="page">خانه</span></nav>
	<section class="hero" aria-labelledby="headline">
		<img class="landscape" src="<?php echo esc_url( shahd_asset( 'img/mountain-1200.webp' ) ); ?>" srcset="<?php echo esc_attr( shahd_hero_srcset() ); ?>" sizes="100vw" width="1536" height="1024" alt="شیشهٔ عسل شهد هستی روی صخره‌ای در کوهستان طلایی" fetchpriority="high" decoding="async">
		<div class="hero-text">
			<div class="eyebrow"><i></i> عسل طبیعی کوهستان</div>
			<h1 id="headline">از دل کوهستان،<br>تا سفره‌ی شما.</h1>
			<p>عطر گل‌های وحشی و گرمای آفتاب، <br>در یک شیشه عسل.</p>
			<a class="primary" href="<?php echo esc_url( $shop_url ); ?>"><svg aria-hidden="true"><use href="#bag"/></svg>کشف عسل‌ها</a>
		</div>
		<div class="seal" aria-hidden="true">
			<svg viewBox="0 0 120 120">
				<defs><path id="ring" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs>
				<circle cx="60" cy="60" r="58" fill="none" stroke="currentColor" stroke-width=".8"/>
				<circle cx="60" cy="60" r="39" fill="none" stroke="currentColor" stroke-width=".65"/>
				<text font-size="9.3" letter-spacing="2.15" fill="currentColor" direction="ltr"><textPath href="#ring">MOUNTAIN HONEY • SHAHD HASTI • </textPath></text>
				<use href="#bee" x="30" y="32" width="60" height="56"/>
			</svg>
		</div>
		<a class="scroll-hint" href="#shop"><span class="mouse"></span>با اسکرول همراه شوید</a>
	</section>

	<section id="shop" class="shop">
		<div class="section-top">
			<div class="eyebrow"><i></i> فروشگاه شهد هستی</div>
			<h2>عسل خود را انتخاب کنید</h2>
			<a class="textlink" href="<?php echo esc_url( $shop_url ); ?>">همهٔ عسل‌ها</a>
		</div>
		<?php if ( $products ) : ?>
			<div class="products">
				<?php foreach ( $products as $product ) : ?>
					<?php shahd_product_card( $product ); ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<p>به‌زودی عسل‌های شهد هستی در فروشگاه قرار می‌گیرند.</p>
			</div>
		<?php endif; ?>
	</section>

	<?php get_template_part( 'template-parts/journey', null, array( 'heading_tag' => 'h2' ) ); ?>

	<?php if ( $latest_posts->have_posts() ) : ?>
		<section id="journal" class="home-journal" aria-labelledby="journal-title">
			<div class="section-top">
				<div class="eyebrow"><i></i> بلاگ شهد هستی</div>
				<h2 id="journal-title">یادداشت‌هایی از کوهستان</h2>
				<a class="textlink" href="<?php echo esc_url( shahd_blog_url() ); ?>">همهٔ مطالب</a>
			</div>
			<div class="journal-grid">
				<?php
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					?>
					<article class="journal-card">
						<a class="journal-link" href="<?php the_permalink(); ?>">
							<?php shahd_plate_image( get_the_ID(), 'medium_large', '', array( 'loading' => 'lazy', 'sizes' => '(max-width: 860px) 35vw, 28vw' ) ); ?>
							<div class="journal-copy">
								<span class="category"><?php echo esc_html( shahd_primary_category( get_the_ID() ) ); ?></span>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
								<span class="read-label">خواندن مطلب</span>
							</div>
						</a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
