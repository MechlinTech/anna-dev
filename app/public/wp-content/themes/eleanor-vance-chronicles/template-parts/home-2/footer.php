<?php
/**
 * Home 2 footer line.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ev_home2 = ev_home2_content();
?>
<footer class="eldenmere-footer"><?php echo esc_html( $ev_home2['footer'] ); ?></footer>
