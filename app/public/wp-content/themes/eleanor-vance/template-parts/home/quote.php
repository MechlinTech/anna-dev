<?php
/**
 * Closing quotation.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$quote = isset( $args['quote'] ) ? $args['quote'] : ev_home_quote();
?>
<section class="w-full bg-surface-container-low py-12 sm:py-16" aria-label="<?php echo esc_attr__( 'Quotation', 'eleanor-vance' ); ?>">
	<blockquote class="closing-quote max-w-3xl mx-auto px-margin text-center reveal">
		<p><?php echo esc_html( $quote['text'] ); ?></p>
		<cite><?php echo esc_html( $quote['cite'] ); ?></cite>
	</blockquote>
</section>
