<?php
/**
 * Letters from the Realm newsletter signup band.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$letters = isset( $args['letters'] ) ? $args['letters'] : evc_home_letters();
?>
<section class="letters-band w-full py-16 sm:py-20 lg:py-24 scroll-mt-20" id="<?php echo esc_attr( $letters['id'] ); ?>">
	<div class="max-w-xl mx-auto px-margin text-center reveal">
		<h2 class="display-section text-primary"><?php echo esc_html( $letters['title'] ); ?></h2>
		<p class="font-body-md text-body-md text-on-surface-variant mt-4"><?php echo esc_html( $letters['text'] ); ?></p>
		<form class="letters-form mt-8" data-newsletter-form novalidate>
			<label class="sr-only" for="newsletter-email"><?php esc_html_e( 'Email address', 'eleanor-vance-custom' ); ?></label>
			<input
				class="form-field is-pill"
				id="newsletter-email"
				name="email"
				type="email"
				autocomplete="email"
				inputmode="email"
				placeholder="<?php echo esc_attr( $letters['placeholder'] ); ?>"
				required
			/>
			<button class="btn btn-gold shrink-0" type="submit" data-newsletter-submit>
				<span><?php echo esc_html( $letters['button'] ); ?></span>
			</button>
		</form>
		<p class="form-note mt-3" data-newsletter-note aria-live="polite"></p>
	</div>
</section>
