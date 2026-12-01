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
<section class="relative w-full py-28 lg:py-36 overflow-hidden bg-primary text-on-primary text-center">
	<div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('<?php echo esc_url( $cta['background'] ); ?>');"></div>
	<div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/80 to-primary/90"></div>
	<div class="relative z-10 max-w-3xl mx-auto px-margin space-y-space-lg reveal">
		<span class="material-symbols-outlined text-secondary-container text-[36px]" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
		<h2 class="font-display-lg text-display-lg text-on-primary"><?php echo esc_html( $cta['title'] ); ?></h2>
		<p class="font-body-lg text-body-lg text-on-primary/85 max-w-xl mx-auto"><?php echo esc_html( $cta['text'] ); ?></p>
		<div class="pt-space-sm">
			<a class="inline-flex items-center gap-space-sm px-8 py-4 rounded-lg bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg shadow-[0_0_28px_rgba(255,212,127,0.4)] hover:bg-secondary-fixed transition-all duration-300 hover:-translate-y-0.5" href="<?php echo esc_url( $cta['cta']['url'] ); ?>">
				<span><?php echo esc_html( $cta['cta']['label'] ); ?></span>
				<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
			</a>
		</div>
	</div>
</section>
