<?php
/**
 * Legacy About page — redirected to Shop (Books).
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_safe_redirect( ev_books_url(), 301 );
exit;
