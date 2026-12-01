<?php
/**
 * About the author section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$about = isset( $args['about'] ) ? $args['about'] : ev_home_about();
?>
<section class="w-full bg-surface-container-low pt-16 pb-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $about['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
		<div class="lg:col-span-5 flex justify-center reveal">
			<div class="relative w-full max-w-sm aspect-[4/5] rounded-xl overflow-hidden shadow-lg bg-surface-container">
				<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $about['alt'] ); ?>" src="<?php echo esc_url( $about['image'] ); ?>" loading="lazy" decoding="async"/>
			</div>
		</div>
		<div class="lg:col-span-7 space-y-space-lg reveal">
			<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary"><?php echo esc_html( $about['eyebrow'] ); ?></span>
			<h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html( $about['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-surface-variant"><?php echo esc_html( $about['text'] ); ?></p>
			<div class="pt-space-sm">
				<a class="inline-flex items-center gap-space-sm px-6 py-3 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors" href="<?php echo esc_url( $about['cta']['url'] ); ?>">
					<span><?php echo esc_html( $about['cta']['label'] ); ?></span>
					<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
				</a>
			</div>
		</div>
	</div>
</section>
