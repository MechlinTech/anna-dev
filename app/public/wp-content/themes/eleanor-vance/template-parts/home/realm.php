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
<section class="relative w-full bg-primary text-on-primary py-16 lg:py-24 overflow-hidden">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-0 items-center">
		<div class="lg:col-span-7 reveal">
			<div class="media-zoom rounded-3xl overflow-hidden shadow-2xl ring-1 ring-secondary-fixed/30 min-h-[320px]">
				<img class="w-full h-full min-h-[320px] lg:min-h-[460px] object-cover" alt="<?php echo esc_attr( $realm['alt'] ); ?>" src="<?php echo esc_url( $realm['image'] ); ?>" loading="lazy" decoding="async"/>
			</div>
		</div>
		<div class="lg:col-span-5 relative z-10 mt-[-3.5rem] lg:mt-0 lg:-ml-16 reveal">
			<div class="rounded-3xl bg-surface text-on-surface shadow-2xl border border-secondary-fixed/50 p-8 lg:p-10 space-y-5">
				<span class="section-kicker"><?php echo esc_html( $realm['eyebrow'] ); ?></span>
				<h2 class="display-section text-primary"><?php echo esc_html( $realm['title'] ); ?></h2>
				<p class="font-body-lg text-body-lg text-on-surface-variant"><?php echo esc_html( $realm['text'] ); ?></p>
				<a class="btn btn-gold" href="<?php echo esc_url( $realm['cta']['url'] ); ?>">
					<span><?php echo esc_html( $realm['cta']['label'] ); ?></span>
					<span class="material-symbols-outlined text-[18px]">explore</span>
				</a>
			</div>
		</div>
	</div>
</section>
