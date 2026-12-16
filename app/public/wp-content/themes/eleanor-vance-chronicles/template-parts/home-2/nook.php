<?php
/**
 * Home 2 "Storyteller's Nook" section.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nook = $args['nook'] ?? ev_home2_content()['nook'];
?>
<section id="nook">
	<div class="nook fr">
		<span class="seal"><?php echo esc_html( $nook['seal'] ); ?></span>
		<h2><?php echo esc_html( $nook['title'] ); ?></h2>
		<p class="drop drop-left"><?php echo esc_html( $nook['text'] ); ?></p>
	</div>
</section>
