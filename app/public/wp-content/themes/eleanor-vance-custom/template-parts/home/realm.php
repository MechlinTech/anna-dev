<?php
/**
 * Realm places and familiars section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$realm = isset( $args['realm'] ) ? $args['realm'] : evc_home_realm();
?>
<section class="realm-band w-full bg-primary text-on-primary py-16 sm:py-20 lg:py-24 scroll-mt-20" id="<?php echo esc_attr( $realm['id'] ); ?>">
	<?php if ( ! empty( $realm['video'] ) ) : ?>
		<div class="realm-media" aria-hidden="true">
			<video
				class="realm-video"
				data-realm-video
				muted
				loop
				playsinline
				preload="none"
				<?php if ( ! empty( $realm['poster'] ) ) : ?>
					poster="<?php echo esc_url( $realm['poster'] ); ?>"
				<?php endif; ?>
			>
				<source data-src="<?php echo esc_url( $realm['video'] ); ?>" type="video/mp4" />
			</video>
		</div>
	<?php endif; ?>
	<div class="realm-scrim" aria-hidden="true"></div>
	<div class="realm-inner max-w-7xl mx-auto px-margin">
		<div class="max-w-3xl reveal">
			<h2 class="display-section text-on-primary"><?php echo esc_html( $realm['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-primary/75 mt-4"><?php echo esc_html( $realm['text'] ); ?></p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mt-10 lg:mt-12">
			<?php foreach ( $realm['places'] as $place ) : ?>
				<article class="realm-card reveal">
					<?php if ( ! empty( $place['image'] ) ) : ?>
						<figure class="realm-vessel">
							<img alt="<?php echo esc_attr( $place['alt'] ); ?>" src="<?php echo esc_url( $place['image'] ); ?>" width="280" height="400" loading="lazy" decoding="async"/>
						</figure>
					<?php else : ?>
						<span class="realm-icon" aria-hidden="true">
							<span class="material-symbols-outlined"><?php echo esc_html( $place['icon'] ); ?></span>
						</span>
					<?php endif; ?>
					<h3 class="font-headline-sm text-headline-sm text-on-primary"><?php echo esc_html( $place['title'] ); ?></h3>
					<p class="font-body-sm text-body-sm text-on-primary/70 mt-2"><?php echo esc_html( $place['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( ! empty( $realm['familiars']['items'] ) ) : ?>
			<div class="realm-familiars">
				<div class="max-w-2xl reveal">
					<h3 class="font-headline-md text-headline-md text-on-primary"><?php echo esc_html( $realm['familiars']['title'] ); ?></h3>
					<?php if ( ! empty( $realm['familiars']['text'] ) ) : ?>
						<p class="font-body-md text-body-md text-on-primary/75 mt-3"><?php echo esc_html( $realm['familiars']['text'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mt-8">
					<?php foreach ( $realm['familiars']['items'] as $familiar ) : ?>
						<article class="realm-card reveal">
							<?php if ( ! empty( $familiar['image'] ) ) : ?>
								<figure class="realm-familiar">
									<img alt="<?php echo esc_attr( $familiar['alt'] ); ?>" src="<?php echo esc_url( $familiar['image'] ); ?>" width="640" height="800" loading="lazy" decoding="async"/>
								</figure>
							<?php endif; ?>
							<p class="realm-kicker"><?php echo esc_html( $familiar['role'] ); ?></p>
							<h3 class="font-headline-sm text-headline-sm text-on-primary mt-2"><?php echo esc_html( $familiar['name'] ); ?></h3>
							<p class="font-body-sm text-body-sm text-on-primary/70 mt-2"><?php echo esc_html( $familiar['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
