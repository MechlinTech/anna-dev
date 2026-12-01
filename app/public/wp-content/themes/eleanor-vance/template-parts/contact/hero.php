<?php
/**
 * Contact page hero.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$contact = isset( $args['contact'] ) ? $args['contact'] : ev_contact_content();
?>
<section class="relative w-full overflow-hidden bg-primary text-on-primary pt-32 pb-20 lg:pt-36 lg:pb-24">
	<div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container to-primary" aria-hidden="true"></div>
	<div class="pointer-events-none absolute inset-0" aria-hidden="true">
		<div class="absolute -top-10 left-[12%] w-2 h-2 rounded-full bg-secondary-fixed/80 firefly"></div>
		<div class="absolute top-[35%] right-[18%] w-1.5 h-1.5 rounded-full bg-secondary-fixed/70 firefly"></div>
		<div class="absolute bottom-[22%] left-[28%] w-2 h-2 rounded-full bg-secondary-fixed/80 firefly"></div>
	</div>

	<div class="relative max-w-7xl mx-auto px-margin">
		<div class="max-w-2xl space-y-5 reveal">
			<span class="section-kicker is-light">
				<?php echo esc_html( $contact['eyebrow'] ); ?>
			</span>
			<h1 class="display-section text-on-primary">
				<?php echo esc_html( $contact['title'] ); ?>
			</h1>
			<p class="font-body-lg text-body-lg text-on-primary/80 max-w-xl">
				<?php echo esc_html( $contact['intro'] ); ?>
			</p>
		</div>
	</div>
</section>
