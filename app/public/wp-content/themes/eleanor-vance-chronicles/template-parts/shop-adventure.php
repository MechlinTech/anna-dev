<?php
/**
 * Shop page — alternating two-column rows (image right / content left, then reversed)
 * displaying only basic product info (cover, title, price) linking to each
 * item's WooCommerce single product page for full details.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shop_products = function_exists( 'ev_wc_shop_products' ) ? ev_wc_shop_products() : array();
?>
<section class="ev-shop-sales" id="shop" aria-label="<?php esc_attr_e( 'Shop', 'eleanor-vance' ); ?>">
	<?php if ( ! empty( $shop_products ) ) : ?>
		<?php foreach ( $shop_products as $index => $wc_item ) : ?>
			<?php $is_reversed = ( 1 === ( $index % 2 ) ); ?>
			<div class="ev-shop-sales__hero">
				<div class="ev-shop-sales__hero-inner<?php echo $is_reversed ? ' ev-shop-sales__hero-inner--reverse' : ''; ?>">
					<div class="ev-shop-sales__copy reveal-on-scroll">
						<h<?php echo 0 === $index ? '1' : '2'; ?> class="ev-shop-sales__title">
							<a class="text-inherit no-underline hover:text-[#d4a24a] transition-colors" href="<?php echo esc_url( $wc_item['permalink'] ); ?>">
								<?php echo esc_html( $wc_item['title'] ); ?>
							</a>
						</h<?php echo 0 === $index ? '1' : '2'; ?>>
						<?php if ( '' !== $wc_item['price_html'] ) : ?>
							<p class="ev-shop-sales__author"><?php echo wp_kses_post( $wc_item['price_html'] ); ?></p>
						<?php endif; ?>
						<a class="ev-shop-sales__buy no-underline" href="<?php echo esc_url( $wc_item['permalink'] ); ?>">
							<?php esc_html_e( 'View Details', 'eleanor-vance' ); ?>
						</a>
					</div>

					<figure class="ev-shop-sales__cover ev-shop-sales__cover--compact reveal-on-scroll">
						<a href="<?php echo esc_url( $wc_item['permalink'] ); ?>">
							<img
								src="<?php echo esc_url( $wc_item['image_url'] ); ?>"
								alt="<?php echo esc_attr( $wc_item['title'] ); ?>"
								loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"
								decoding="async"
							/>
						</a>
					</figure>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else : ?>
		<div class="ev-shop-sales__hero">
			<div class="ev-shop-sales__panel">
				<p class="ev-shop-sales__author"><?php esc_html_e( 'No products are currently available in the shop.', 'eleanor-vance' ); ?></p>
			</div>
		</div>
	<?php endif; ?>
</section>
