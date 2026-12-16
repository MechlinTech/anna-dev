<?php
/**
 * Closing quotation section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quote = isset( $args['quote'] ) ? $args['quote'] : evc_home_quote();
?>
<section class="w-full bg-surface-container-low py-12 sm:py-16" aria-label="<?php esc_attr_e( 'Quotation', 'eleanor-vance-custom' ); ?>">
	<blockquote class="closing-quote max-w-3xl mx-auto px-margin text-center reveal">
		<p><?php echo esc_html( $quote['text'] ); ?></p>
		<cite><?php echo esc_html( $quote['cite'] ); ?></cite>
	</blockquote>
</section>
