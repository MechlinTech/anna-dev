<?php
/**
 * Footer newsletter signup.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$footer     = isset( $args['footer'] ) ? $args['footer'] : ev_footer_config();
$newsletter = $footer['newsletter'];
?>
<div class="lg:col-span-4 reveal">
	<h3 class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed mb-space-sm">
		<?php echo esc_html( $newsletter['title'] ); ?>
	</h3>
	<p class="font-body-sm text-body-sm text-on-primary/70 mb-space-md">
		<?php echo esc_html( $newsletter['text'] ); ?>
	</p>
	<form class="flex flex-col sm:flex-row gap-space-sm" data-newsletter-form novalidate>
		<label class="sr-only" for="newsletter-email">Email address</label>
		<input
			class="form-field"
			id="newsletter-email"
			name="email"
			type="email"
			autocomplete="email"
			placeholder="<?php echo esc_attr( $newsletter['placeholder'] ); ?>"
			required
		/>
		<button
			class="btn btn-gold shrink-0"
			type="submit"
			data-newsletter-submit
		>
			<span><?php echo esc_html( $newsletter['button'] ); ?></span>
		</button>
	</form>
	<p class="form-note mt-space-sm" data-newsletter-note aria-live="polite"></p>
</div>
