<?php
/**
 * Eldenmere "Chronicles" section: the three-volume tome carousel.
 *
 * Pages are rendered by assets/js/home-eldenmere.js from the books data.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$chronicles = $args['chronicles'] ?? evc_eldenmere_content()['chronicles'];
?>
<section id="chronicles">
	<h2><?php echo esc_html( $chronicles['title'] ); ?></h2>
	<p class="lede"><?php echo esc_html( $chronicles['lede'] ); ?></p>
	<div class="tome fr" id="tome">
		<div class="pg" id="left"></div>
		<div class="pg r" id="right"></div>
	</div>
	<div class="flip">
		<button type="button" id="prev"><?php esc_html_e( '← Previous book', 'eleanor-vance-custom' ); ?></button>
		<button type="button" id="next"><?php esc_html_e( 'Next book →', 'eleanor-vance-custom' ); ?></button>
	</div>
</section>
