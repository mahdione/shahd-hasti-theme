<?php
/**
 * Pinned "flower to jar" journey section.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;

$heading_tag = isset( $args['heading_tag'] ) ? $args['heading_tag'] : 'h2';
$shop_url    = shahd_shop_url();
$stage_tag   = ( 'h1' === $heading_tag ) ? 'h2' : 'h3';
?>
<section id="journey" aria-labelledby="journey-title">
	<div class="journey-track">
	<div class="journey-pin">
		<div class="journey-strip">
			<div class="journey-head">
				<div class="eyebrow"><i></i> از شکوفه تا شیشه</div>
				<<?php echo tag_escape( $heading_tag ); ?> id="journey-title">مسیر تولید عسل</<?php echo tag_escape( $heading_tag ); ?>>
			</div>
			<div class="stops" aria-label="انتخاب مرحلهٔ تولید"></div>
		</div>
		<div class="stage-body">
			<div class="stage-visual">
				<div class="sun-ring"></div>
				<div class="frame-stack">
					<img src="<?php echo esc_url( shahd_asset( 'img/stage-0.webp' ) ); ?>" alt="شکوفه‌های کوهستان" class="frame" width="627" height="627" loading="lazy" decoding="async">
					<img src="<?php echo esc_url( shahd_asset( 'img/stage-1.webp' ) ); ?>" alt="شان عسل" class="frame" width="627" height="627" loading="lazy" decoding="async">
					<img src="<?php echo esc_url( shahd_asset( 'img/stage-2.webp' ) ); ?>" alt="برداشت عسل" class="frame" width="627" height="627" loading="lazy" decoding="async">
					<img src="<?php echo esc_url( shahd_asset( 'img/stage-3.webp' ) ); ?>" alt="شیشهٔ آمادهٔ عسل" class="frame" width="627" height="627" loading="lazy" decoding="async">
				</div>
			</div>
			<div class="stage-copy">
				<span class="stage-index">مرحلهٔ ۱ از ۴</span>
				<<?php echo tag_escape( $stage_tag ); ?> id="stage-title">آغاز در گل‌های وحشی</<?php echo tag_escape( $stage_tag ); ?>>
				<p id="stage-desc">در دامنه‌های کوهستان، زنبورها از گلی به گل دیگر می‌روند. عطر هر شکوفه، نخستین نشانهٔ طعمی است که به شیشه می‌رسد.</p>
				<a id="stage-shop" class="textlink" href="<?php echo esc_url( $shop_url ); ?>">مشاهدهٔ عسل‌ها</a>
			</div>
		</div>
		<div class="stage-track"><i></i></div>
	</div>
	</div>
</section>
