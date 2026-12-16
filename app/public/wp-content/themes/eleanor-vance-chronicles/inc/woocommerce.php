<?php
/**
 * WooCommerce integration: keeps the custom Shop UI while powering real cart/checkout
 * and supporting additional WooCommerce products in the future.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register WooCommerce theme support.
 */
function ev_wc_theme_support() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'ev_wc_theme_support' );

/**
 * Remove the default WooCommerce sidebar (Search, Pages, Archives, Categories) from product/shop pages.
 */
function ev_wc_remove_sidebar() {
	if ( class_exists( 'WooCommerce' ) ) {
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	}
}
add_action( 'wp', 'ev_wc_remove_sidebar' );

/**
 * Render WooCommerce product tab buttons right after the SKU/meta block in the summary.
 */
function ev_wc_summary_tabs() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );
	if ( empty( $product_tabs ) ) {
		return;
	}
	?>
	<div class="ev-wc-summary-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Product details tabs', 'eleanor-vance' ); ?>">
		<ul>
			<?php
			$first = true;
			foreach ( $product_tabs as $key => $product_tab ) :
				?>
				<li class="<?php echo esc_attr( $key ); ?>_tab<?php echo $first ? ' active' : ''; ?>" role="presentation">
					<a href="#tab-<?php echo esc_attr( $key ); ?>" data-ev-wc-tab="<?php echo esc_attr( $key ); ?>">
						<?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?>
					</a>
				</li>
				<?php
				$first = false;
			endforeach;
			?>
		</ul>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'ev_wc_summary_tabs', 45 );

/**
 * Add a theme body class on WooCommerce Cart, Checkout, Account, and Product pages.
 *
 * @param array<int,string> $classes Existing body classes.
 * @return array<int,string>
 */
function ev_wc_body_class( $classes ) {
	if ( function_exists( 'is_woocommerce' ) && ( is_product() || is_shop() || is_product_taxonomy() ) ) {
		$classes[] = 'ev-page-shop';
		$classes[] = 'ev-wc-page';
		return $classes;
	}

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'ev-wc-page';
	}

	return $classes;
}
add_filter( 'body_class', 'ev_wc_body_class' );

/**
 * Locate the WooCommerce product ID for the featured "Two Lumps of Sugar" book.
 *
 * @return int Product ID, or 0 if not found.
 */
function ev_wc_featured_product_id() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return 0;
	}

	$stored = (int) get_option( 'ev_wc_featured_product_id', 0 );
	if ( $stored > 0 && 'product' === get_post_type( $stored ) && 'publish' === get_post_status( $stored ) ) {
		return $stored;
	}

	$products = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => 20,
		)
	);

	foreach ( $products as $product ) {
		if ( false !== stripos( $product->get_name(), 'Two Lumps of Sugar' ) ) {
			update_option( 'ev_wc_featured_product_id', (int) $product->get_id(), false );
			return (int) $product->get_id();
		}
	}

	return 0;
}

/**
 * Build modal edition entries from the featured WooCommerce variable product.
 *
 * @param string $book_id Theme book ID.
 * @return array<int,array<string,mixed>> Empty array if WooCommerce variations are unavailable.
 */
function ev_wc_editions_for_book( $book_id ) {
	if ( 'whispering-oak' !== $book_id || ! class_exists( 'WooCommerce' ) ) {
		return array();
	}

	$product_id = ev_wc_featured_product_id();
	if ( ! $product_id ) {
		return array();
	}

	$product = wc_get_product( $product_id );
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return array();
	}

	$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
	$editions = array();

	foreach ( $product->get_available_variations() as $variation_data ) {
		$variation = wc_get_product( $variation_data['variation_id'] );
		if ( ! $variation || ! $variation->is_purchasable() ) {
			continue;
		}

		$attrs      = $variation->get_attributes();
		$attr_key   = $attrs ? key( $attrs ) : 'edition';
		$attr_value = $attrs ? reset( $attrs ) : '';
		$name       = $attr_value ? $attr_value : $variation->get_name();
		$price_raw  = $variation->get_price();
		$price      = '' !== $price_raw ? html_entity_decode( wp_strip_all_tags( wc_price( $price_raw ) ), ENT_QUOTES, 'UTF-8' ) : '';
		$detail     = wp_strip_all_tags( (string) $variation->get_description() );
		if ( '' === $detail ) {
			$detail = $variation->is_virtual()
				? __( 'Instant digital edition via WooCommerce', 'eleanor-vance' )
				: __( 'Printed edition shipped via WooCommerce', 'eleanor-vance' );
		}

		$add_url = add_query_arg(
			array(
				'add-to-cart'                  => $product_id,
				'variation_id'                 => (int) $variation->get_id(),
				'attribute_' . sanitize_title( $attr_key ) => $attr_value,
			),
			$cart_url
		);

		$editions[] = array(
			'name'            => $name,
			'price'           => $price,
			'detail'          => $detail,
			'product_id'      => $product_id,
			'variation_id'    => (int) $variation->get_id(),
			'add_to_cart_url' => $add_url,
		);
	}

	return $editions;
}

/**
 * Return all published WooCommerce products for the Shop page (basic info only).
 *
 * @return array<int,array<string,mixed>>
 */
function ev_wc_shop_products() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array();
	}

	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => -1,
			'orderby' => 'menu_order date',
			'order'   => 'ASC',
		)
	);

	if ( empty( $products ) ) {
		return array();
	}

	$featured_id = ev_wc_featured_product_id();
	$items       = array();
	foreach ( $products as $product ) {
		$pid       = (int) $product->get_id();
		$image_id  = $product->get_image_id();
		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : wc_placeholder_img_src( 'large' );

		if ( $featured_id && $pid === $featured_id ) {
			$img_rel  = '/assets/images/book-two-lumps-hardcover.gif';
			$img_path = get_template_directory() . $img_rel;
			if ( file_exists( $img_path ) ) {
				$image_url = add_query_arg( 'ver', (string) filemtime( $img_path ), get_template_directory_uri() . $img_rel );
			}
		} elseif ( false !== stripos( $product->get_name(), 'Coloring Book' ) ) {
			$gif_rel  = '/assets/images/book-two-lumps-coloring.gif';
			$gif_path = get_template_directory() . $gif_rel;
			if ( file_exists( $gif_path ) ) {
				$image_url = add_query_arg( 'ver', (string) filemtime( $gif_path ), get_template_directory_uri() . $gif_rel );
			}
		}

		$items[] = array(
			'id'         => $pid,
			'title'      => $product->get_name(),
			'price_html' => $product->get_price_html(),
			'image_url'  => $image_url,
			'permalink'  => $product->get_permalink(),
		);
	}

	return $items;
}

/**
 * Return any additional published WooCommerce products (for multi-product expansion).
 *
 * @return array<int,array<string,mixed>>
 */
function ev_wc_additional_products() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array();
	}

	$featured_id = ev_wc_featured_product_id();
	$products    = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 24,
			'orderby' => 'menu_order date',
			'order'   => 'ASC',
			'exclude' => $featured_id ? array( $featured_id ) : array(),
		)
	);

	if ( empty( $products ) ) {
		return array();
	}

	$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
	$items    = array();

	foreach ( $products as $product ) {
		$is_simple = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
		$image_id  = $product->get_image_id();
		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : wc_placeholder_img_src( 'large' );

		$items[] = array(
			'id'               => (int) $product->get_id(),
			'title'            => $product->get_name(),
			'price_html'       => $product->get_price_html(),
			'image_url'        => $image_url,
			'permalink'        => $product->get_permalink(),
			'short_desc'       => wp_strip_all_tags( (string) $product->get_short_description() ),
			'action_url'       => $is_simple
				? add_query_arg( 'add-to-cart', (int) $product->get_id(), $cart_url )
				: $product->get_permalink(),
			'action_label'     => $is_simple
				? __( 'Add to Cart', 'eleanor-vance' )
				: __( 'Select Options', 'eleanor-vance' ),
		);
	}

	return $items;
}

/**
 * Current WooCommerce cart item count.
 *
 * @return int
 */
function ev_wc_cart_count() {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}

	return (int) WC()->cart->get_cart_contents_count();
}

/**
 * Refresh the header cart count badge during WooCommerce AJAX fragment updates.
 *
 * @param array<string,string> $fragments Existing fragments.
 * @return array<string,string>
 */
function ev_wc_cart_count_fragment( $fragments ) {
	$count = ev_wc_cart_count();
	ob_start();
	?>
	<span class="ev-header-cart__count<?php echo 0 === $count ? ' is-empty' : ''; ?>" data-ev-cart-count><?php echo esc_html( $count ); ?></span>
	<?php
	$fragments['[data-ev-cart-count]'] = trim( (string) ob_get_clean() );

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'ev_wc_cart_count_fragment' );
