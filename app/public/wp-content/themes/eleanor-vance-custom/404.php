<?php
/**
 * 404 Not Found template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="w-full pt-16 bg-surface">
	<section class="w-full py-24 sm:py-32">
		<div class="max-w-2xl mx-auto px-margin text-center">
			<p class="section-kicker"><?php esc_html_e( '404 · Uncharted Path', 'eleanor-vance-custom' ); ?></p>
			<h1 class="display-section text-primary mt-3">
				<?php esc_html_e( 'This trail has wandered off the map.', 'eleanor-vance-custom' ); ?>
			</h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant mt-5">
				<?php esc_html_e( 'The page you are looking for may have moved or never been inked. Return to the clearing to begin again.', 'eleanor-vance-custom' ); ?>
			</p>
			<div class="mt-8 flex flex-wrap justify-center gap-3">
				<a class="btn btn-forest" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span><?php esc_html_e( 'Return Home', 'eleanor-vance-custom' ); ?></span>
				</a>
				<?php if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) : ?>
					<a class="btn btn-outline" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
						<span><?php esc_html_e( 'Browse Shop', 'eleanor-vance-custom' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
