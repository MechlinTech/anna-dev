<?php
/**
 * Magical world / realm section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$realm = isset( $args['realm'] ) ? $args['realm'] : ev_home_realm();
?>
<section class="relative w-full bg-primary-container text-on-primary py-24 lg:py-32 overflow-hidden">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
		<div class="lg:col-span-7 reveal">
			<div class="rounded-xl overflow-hidden shadow-2xl">
				<img class="w-full aspect-[16/10] object-cover" alt="<?php echo esc_attr( $realm['alt'] ); ?>" src="<?php echo esc_url( $realm['image'] ); ?>" loading="lazy" decoding="async"/>
			</div>
		</div>
		<div class="lg:col-span-5 space-y-space-lg lg:pl-8 reveal">
			<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed"><?php echo esc_html( $realm['eyebrow'] ); ?></span>
			<h2 class="font-headline-lg text-headline-lg text-on-primary"><?php echo esc_html( $realm['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-primary/85"><?php echo esc_html( $realm['text'] ); ?></p>
			<div class="pt-space-sm">
				<a class="inline-flex items-center gap-space-sm px-6 py-3.5 rounded-lg bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg hover:bg-secondary-fixed transition-colors" href="<?php echo esc_url( $realm['cta']['url'] ); ?>">
					<span><?php echo esc_html( $realm['cta']['label'] ); ?></span>
					<span class="material-symbols-outlined text-[18px]">explore</span>
				</a>
			</div>
		</div>
	</div>
</section>
