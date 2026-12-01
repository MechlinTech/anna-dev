<?php
/**
 * Realm places.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$realm = isset( $args['realm'] ) ? $args['realm'] : ev_home_realm();
?>
<section class="w-full bg-primary text-on-primary py-16 sm:py-20 lg:py-24 scroll-mt-20" id="<?php echo esc_attr( $realm['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="max-w-3xl reveal">
			<h2 class="display-section text-on-primary"><?php echo esc_html( $realm['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-primary/75 mt-4"><?php echo esc_html( $realm['text'] ); ?></p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mt-10 lg:mt-12">
			<?php foreach ( $realm['places'] as $place ) : ?>
				<article class="realm-card reveal">
					<span class="realm-icon" aria-hidden="true">
						<span class="material-symbols-outlined"><?php echo esc_html( $place['icon'] ); ?></span>
					</span>
					<h3 class="font-headline-sm text-headline-sm text-on-primary"><?php echo esc_html( $place['title'] ); ?></h3>
					<p class="font-body-sm text-body-sm text-on-primary/70 mt-2"><?php echo esc_html( $place['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
