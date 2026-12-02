<?php
/**
 * Site footer.
 *
 * @package Shahd_Kooh
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer">
	<?php shahd_brand(); ?>
	<nav class="footnav" aria-label="منوی پایین صفحه">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'depth'          => 1,
				'fallback_cb'    => 'shahd_footer_menu_fallback',
			)
		);
		?>
	</nav>
	<a href="#top">بازگشت به بالا</a>
</footer>

<dialog id="cart" aria-label="سبد خرید">
	<div id="cart-panel">
		<?php echo shahd_mini_cart_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="toast-stack toast-stack--drawer" role="status" aria-live="polite" aria-atomic="false"></div>
</dialog>
<div class="toast-stack site-toast-stack" role="status" aria-live="polite" aria-atomic="false"></div>

<?php wp_footer(); ?>
</body>
</html>
