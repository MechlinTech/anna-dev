<?php
/**
 * WooCommerce theme support and integration hooks.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce support and product gallery features.
 */
function evc_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 420,
			'single_image_width'    => 720,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'evc_woocommerce_setup' );

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Replace default WooCommerce content wrappers with theme-styled wrappers.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

/**
 * Open WooCommerce main content wrapper.
 */
function evc_woocommerce_wrapper_before() {
	echo '<main id="primary" class="w-full evc-woo-wrap"><div class="evc-woo-inner">';
}
add_action( 'woocommerce_before_main_content', 'evc_woocommerce_wrapper_before', 10 );

/**
 * Close WooCommerce main content wrapper.
 */
function evc_woocommerce_wrapper_after() {
	echo '</div></main>';
}
add_action( 'woocommerce_after_main_content', 'evc_woocommerce_wrapper_after', 10 );

/**
 * Render the header cart badge link.
 */
function evc_header_cart_link() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}

	$count = WC()->cart->get_cart_contents_count();
	?>
	<a
		class="evc-header-cart"
		href="<?php echo esc_url( wc_get_cart_url() ); ?>"
		aria-label="<?php echo esc_attr__( 'View shopping cart', 'eleanor-vance-custom' ); ?>"
	>
		<span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_bag</span>
		<span class="evc-header-cart__count"><?php echo esc_html( (string) $count ); ?></span>
	</a>
	<?php
}

/**
 * Refresh header cart badge via WooCommerce AJAX fragments.
 *
 * @param array<string,string> $fragments Cart fragments.
 * @return array<string,string>
 */
function evc_woocommerce_cart_fragment( $fragments ) {
	ob_start();
	evc_header_cart_link();
	$fragments['a.evc-header-cart'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'evc_woocommerce_cart_fragment' );
