<?php
/**
 * Eldenmere hero: fireflies canvas, title, and floating creature cards.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero = $args['hero'] ?? evc_eldenmere_content()['hero'];
?>
<header class="hero" id="hollow">
	<canvas id="ff" aria-hidden="true"></canvas>
	<div class="hero-in">
		<svg class="vine" aria-hidden="true"><use href="#vn"></use></svg>
		<h1><?php echo esc_html( $hero['title'] ); ?></h1>
		<p><?php echo esc_html( $hero['text'] ); ?></p>
		<a class="eld-btn" href="<?php echo esc_url( $hero['primary']['url'] ); ?>"><?php echo esc_html( $hero['primary']['label'] ); ?></a><a class="eld-btn eld-btn--ghost" href="<?php echo esc_url( $hero['secondary']['url'] ); ?>"><?php echo esc_html( $hero['secondary']['label'] ); ?></a>
		<div class="cards" id="cards" aria-label="<?php esc_attr_e( 'Creatures of Eldenmere', 'eleanor-vance-custom' ); ?>">
			<?php foreach ( $hero['cards'] as $card ) : ?>
				<div class="cc<?php echo $card['paper'] ? ' paper' : ''; ?>" title="<?php echo esc_attr( $card['title'] ); ?>">
					<img<?php echo $card['mul'] ? ' class="mul"' : ''; ?> src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>">
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</header>
