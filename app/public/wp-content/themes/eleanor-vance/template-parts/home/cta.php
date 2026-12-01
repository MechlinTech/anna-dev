<?php
/**
 * Closing call-to-action section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$cta = isset( $args['cta'] ) ? $args['cta'] : ev_home_cta();
?>
<section class="relative w-full min-h-[70vh] flex items-center overflow-hidden bg-primary text-on-primary text-center">
	<div class="absolute inset-0 bg-cover bg-center scale-105" style="background-image: url('<?php echo esc_url( $cta['background'] ); ?>');"></div>
	<div class="absolute inset-0 cta-veil"></div>
	<div aria-hidden="true" class="pointer-events-none absolute inset-0">
		<div class="firefly absolute top-1/4 left-1/4 w-2 h-2 rounded-full bg-secondary-container/80"></div>
		<div class="firefly absolute bottom-1/3 right-1/4 w-1.5 h-1.5 rounded-full bg-secondary-fixed/80"></div>
		<div class="firefly absolute top-1/2 right-1/3 w-2 h-2 rounded-full bg-secondary-container/70"></div>
	</div>
	<div class="relative z-10 max-w-3xl mx-auto px-margin py-28 space-y-6 reveal">
		<span class="material-symbols-outlined text-secondary-container text-[40px]" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
		<h2 class="display-hero text-on-primary"><?php echo esc_html( $cta['title'] ); ?></h2>
		<p class="font-body-lg text-body-lg text-on-primary/85 max-w-xl mx-auto"><?php echo esc_html( $cta['text'] ); ?></p>
		<div class="pt-2">
			<a class="btn btn-gold" href="<?php echo esc_url( $cta['cta']['url'] ); ?>">
				<span><?php echo esc_html( $cta['cta']['label'] ); ?></span>
				<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
			</a>
		</div>
	</div>
</section>
