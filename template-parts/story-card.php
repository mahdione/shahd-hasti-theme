<?php
/**
 * Story card used in listings and related posts.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;
?>
<a class="story-card" href="<?php the_permalink(); ?>">
	<?php shahd_plate_image( get_the_ID(), 'medium_large', '', array( 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 35vw, 12vw' ) ); ?>
	<div>
		<span class="category"><?php echo esc_html( shahd_primary_category( get_the_ID() ) ); ?></span>
		<h3><?php the_title(); ?></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26, '…' ) ); ?></p>
	</div>
</a>
