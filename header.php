<?php
/**
 * Site header.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">رفتن به محتوای اصلی</a>
<?php shahd_svg_icons(); ?>

<header class="site-header" id="top">
	<div class="navwrap">
		<?php shahd_brand(); ?>
		<nav class="mainnav" aria-label="منوی اصلی">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '<ul>%3$s</ul>',
					'depth'          => 1,
					'fallback_cb'    => 'shahd_primary_menu_fallback',
				)
			);
			?>
		</nav>
		<button class="basket" type="button" data-open-cart aria-label="باز کردن سبد خرید">
			<svg aria-hidden="true"><use href="#bag"/></svg>
			<span>سبد خرید</span>
			<em id="cart-count"><?php echo esc_html( shahd_cart_count() ); ?></em>
		</button>
	</div>
</header>
