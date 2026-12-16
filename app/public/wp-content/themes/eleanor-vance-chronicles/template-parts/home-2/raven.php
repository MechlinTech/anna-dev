<?php
/**
 * Home 2 "Send a Raven" newsletter form.
 *
 * Submits to the existing ev_dispatch_subscribe AJAX action (see assets/js/home-2.js).
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$raven = $args['raven'] ?? ev_home2_content()['raven'];
?>
<section id="raven">
	<h2><?php echo esc_html( $raven['title'] ); ?></h2>
	<p class="lede"><?php echo esc_html( $raven['lede'] ); ?></p>
	<form id="rv">
		<label for="em" class="sr-only"><?php echo esc_html( $raven['label'] ); ?></label>
		<input id="em" name="email" type="email" required autocomplete="email" placeholder="<?php echo esc_attr( $raven['placeholder'] ); ?>">
		<button class="eld-btn" type="submit"><?php echo esc_html( $raven['button'] ); ?></button>
	</form>
	<p id="msg" role="status" aria-live="polite"></p>
</section>
