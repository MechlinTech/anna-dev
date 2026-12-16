<?php
/**
 * Familiar GIF slider: intro plus a three-slide portrait carousel.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args {
 *     @type array $section Section data (see ev_section_types()).
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s = isset( $args['section'] ) ? $args['section'] : array();
if ( empty( $s ) ) {
	return;
}

$familiars = array();
foreach ( array( 1, 2, 3 ) as $n ) {
	$key = 'frame_' . $n;
	$url = ev_section_image( $s, $key );
	if ( ! $url ) {
		continue;
	}
	$familiars[] = array(
		'url'  => $url,
		'name' => isset( $s[ $key . '_name' ] ) ? (string) $s[ $key . '_name' ] : '',
		'role' => isset( $s[ $key . '_role' ] ) ? (string) $s[ $key . '_role' ] : '',
		'text' => isset( $s[ $key . '_text' ] ) ? (string) $s[ $key . '_text' ] : '',
		'alt'  => isset( $s[ $key . '_alt' ] ) ? (string) $s[ $key . '_alt' ] : '',
	);
}

if ( empty( $familiars ) ) {
	return;
}

$section_id = ! empty( $s['anchor'] ) ? sanitize_title( $s['anchor'] ) : 'familiars';
$tones      = array( 'ember', 'honey', 'silk' );
$count      = count( $familiars );
?>
<section
	id="<?php echo esc_attr( $section_id ); ?>"
	class="ev-familiars scroll-mt-20"
	data-familiars-slider
	aria-roledescription="<?php esc_attr_e( 'carousel', 'eleanor-vance' ); ?>"
	aria-label="<?php echo esc_attr( ! empty( $s['title'] ) ? $s['title'] : __( 'The Familiars', 'eleanor-vance' ) ); ?>"
>
	<header class="ev-familiars__intro reveal-on-scroll">
		<div class="ev-familiars__intro-inner">
			<?php if ( ! empty( $s['label'] ) ) : ?>
				<p class="ev-familiars__eyebrow"><?php echo esc_html( $s['label'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $s['title'] ) ) : ?>
				<h2 class="ev-familiars__title"><?php echo esc_html( $s['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $s['text'] ) ) : ?>
				<p class="ev-familiars__lede"><?php echo esc_html( $s['text'] ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<div class="ev-familiars__slider">
		<div class="ev-familiars__viewport">
			<div class="ev-familiars__track" data-familiars-track>
				<?php foreach ( $familiars as $index => $familiar ) : ?>
					<?php
					$tone_slug = $tones[ $index % 3 ];
					$slide_id  = $section_id . '-' . sanitize_title( $familiar['name'] ? $familiar['name'] : 'familiar-' . ( $index + 1 ) );
					$label     = $familiar['name'] ? $familiar['name'] : sprintf(
						/* translators: %d: slide number */
						__( 'Familiar %d', 'eleanor-vance' ),
						$index + 1
					);
					?>
					<article
						id="<?php echo esc_attr( $slide_id ); ?>"
						class="ev-familiar ev-familiar--<?php echo esc_attr( $tone_slug ); ?><?php echo 0 === $index ? ' is-active' : ''; ?>"
						data-familiar-slide
						data-familiar-index="<?php echo esc_attr( (string) $index ); ?>"
						aria-label="<?php echo esc_attr( sprintf(
							/* translators: 1: current slide, 2: total slides, 3: familiar name */
							__( 'Slide %1$d of %2$d: %3$s', 'eleanor-vance' ),
							$index + 1,
							$count,
							$label
						) ); ?>"
						<?php echo 0 === $index ? '' : 'inert'; ?>
					>
						<div class="ev-familiar__inner">
							<div class="ev-familiar__media">
								<div class="ev-familiar__stage">
									<div class="ev-familiar__glow" aria-hidden="true"></div>
									<div class="ev-familiar__ring" aria-hidden="true"></div>
									<figure class="ev-familiar__figure">
										<img
											src="<?php echo esc_url( $familiar['url'] ); ?>"
											alt="<?php echo esc_attr( $familiar['alt'] ? $familiar['alt'] : $familiar['name'] ); ?>"
											width="720"
											height="720"
											loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"
											decoding="async"
											draggable="false"
										/>
									</figure>
								</div>
							</div>

							<div class="ev-familiar__copy">
								<?php if ( '' !== $familiar['role'] ) : ?>
									<p class="ev-familiar__role"><?php echo esc_html( $familiar['role'] ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $familiar['name'] ) : ?>
									<h3 class="ev-familiar__name"><?php echo esc_html( $familiar['name'] ); ?></h3>
								<?php endif; ?>
								<?php if ( '' !== $familiar['text'] ) : ?>
									<p class="ev-familiar__text"><?php echo esc_html( $familiar['text'] ); ?></p>
								<?php endif; ?>
								<div class="ev-familiar__rule" aria-hidden="true"></div>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( $count > 1 ) : ?>
			<div class="ev-familiars__controls">
				<button
					type="button"
					class="ev-familiars__nav ev-familiars__nav--prev"
					data-familiars-prev
					aria-label="<?php esc_attr_e( 'Previous familiar', 'eleanor-vance' ); ?>"
				>
					<span aria-hidden="true">‹</span>
				</button>

				<div class="ev-familiars__dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose a familiar', 'eleanor-vance' ); ?>">
					<?php foreach ( $familiars as $index => $familiar ) : ?>
						<?php
						$dot_label = $familiar['name']
							? $familiar['name']
							: sprintf(
								/* translators: %d: slide number */
								__( 'Familiar %d', 'eleanor-vance' ),
								$index + 1
							);
						?>
						<button
							type="button"
							class="ev-familiars__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
							role="tab"
							data-familiars-dot
							data-familiars-index="<?php echo esc_attr( (string) $index ); ?>"
							aria-label="<?php echo esc_attr( $dot_label ); ?>"
							aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						></button>
					<?php endforeach; ?>
				</div>

				<button
					type="button"
					class="ev-familiars__nav ev-familiars__nav--next"
					data-familiars-next
					aria-label="<?php esc_attr_e( 'Next familiar', 'eleanor-vance' ); ?>"
				>
					<span aria-hidden="true">›</span>
				</button>
			</div>
		<?php endif; ?>
	</div>
</section>
