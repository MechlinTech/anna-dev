<?php
/**
 * Template Name: Characters
 *
 * Characters page. Every block is a section managed under Page Sections > Characters in the admin.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
ev_render_sections( 'characters' );
get_footer();