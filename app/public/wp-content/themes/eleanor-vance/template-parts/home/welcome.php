<?php
/**
 * Welcome / prologue section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$welcome = isset( $args['welcome'] ) ? $args['welcome'] : ev_home_welcome();
?>
<section class="w-full bg-surface-container-low py-24 lg:py-32">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
		<div class="lg:col-span-6 space-y-space-lg reveal">
			<div class="flex items-center gap-space-sm text-secondary">
				<span class="font-label-sm text-label-sm uppercase tracking-widest"><?php echo esc_html( $welcome['eyebrow'] ); ?></span>
			</div>
			<h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html( $welcome['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed"><?php echo esc_html( $welcome['text'] ); ?></p>
			<p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( $welcome['aside'] ); ?></p>
		</div>
		<div class="lg:col-span-6 lg:pl-12 reveal">
			<div class="relative rounded-xl overflow-hidden bg-surface-container p-4 shadow-md">
				<img class="w-full aspect-[4/3] object-cover rounded-lg" alt="<?php echo esc_attr( $welcome['alt'] ); ?>" src="<?php echo esc_url( $welcome['image'] ); ?>" loading="lazy" decoding="async"/>
			</div>
		</div>
	</div>
</section>
