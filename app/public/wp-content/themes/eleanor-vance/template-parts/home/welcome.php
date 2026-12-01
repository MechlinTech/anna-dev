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
<section class="w-full bg-surface py-24 lg:py-32" id="welcome-story">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
		<div class="lg:col-span-6 space-y-6 reveal">
			<span class="section-kicker"><?php echo esc_html( $welcome['eyebrow'] ); ?></span>
			<h2 class="display-section text-primary"><?php echo esc_html( $welcome['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed"><?php echo esc_html( $welcome['text'] ); ?></p>
			<p class="pull-quote"><?php echo esc_html( $welcome['aside'] ); ?></p>
		</div>
		<div class="lg:col-span-6 reveal">
			<div class="offset-frame">
				<div class="relative z-10 rounded-3xl overflow-hidden bg-surface-container p-3 gold-ring">
					<img class="w-full aspect-[4/3] object-cover rounded-2xl" alt="<?php echo esc_attr( $welcome['alt'] ); ?>" src="<?php echo esc_url( $welcome['image'] ); ?>" loading="lazy" decoding="async"/>
				</div>
			</div>
		</div>
	</div>
</section>
