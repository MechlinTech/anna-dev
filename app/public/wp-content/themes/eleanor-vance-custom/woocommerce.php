<?php
/**
 * WooCommerce main template wrapper.
 *
 * Ensures Shop, Product Archive, and Single Product views inherit the theme shell.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="w-full evc-woo-wrap">
	<div class="evc-woo-inner">
		<?php
		if ( function_exists( 'woocommerce_content' ) ) {
			woocommerce_content();
		}
		?>
	</div>
</main>
<?php
get_footer();
