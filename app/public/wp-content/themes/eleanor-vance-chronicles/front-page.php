<?php
/**
 * Template Name: Home
 *
 * Front page. Every block is a section managed under Page Sections > Home in the admin.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
ev_render_sections( 'home' );
get_footer();