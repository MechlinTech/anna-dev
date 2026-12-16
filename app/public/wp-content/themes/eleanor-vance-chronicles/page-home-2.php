<?php
/**
 * Template Name: Home 2
 *
 * "The Chronicles of Eldenmere" landing page. Used automatically by the page with the
 * slug "home-2", or select it from Page Attributes > Template on any page.
 *
 * Content: inc/home-2.php. Markup: template-parts/home-2/. Styles: assets/css/home-2.css.
 * Behaviour: assets/js/home-2.js. The header and footer swap to the Home 2 versions
 * (see header.php and footer.php); every other page is unchanged.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ev_home2 = ev_home2_content();

get_header();

get_template_part( 'template-parts/home-2/hero', null, array( 'hero' => $ev_home2['hero'] ) );
get_template_part( 'template-parts/home-2/chronicles', null, array( 'chronicles' => $ev_home2['chronicles'] ) );
get_template_part( 'template-parts/home-2/bestiary', null, array( 'bestiary' => $ev_home2['bestiary'] ) );
get_template_part( 'template-parts/home-2/nook', null, array( 'nook' => $ev_home2['nook'] ) );
get_template_part( 'template-parts/home-2/raven', null, array( 'raven' => $ev_home2['raven'] ) );

get_footer();
