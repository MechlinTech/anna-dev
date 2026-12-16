<?php
/**
 * Eldenmere front page footer line.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home = evc_eldenmere_content();
?>
<footer class="eldenmere-footer"><?php echo esc_html( $home['footer'] ); ?></footer>
