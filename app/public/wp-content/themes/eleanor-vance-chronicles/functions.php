<?php
/**
 * Eleanor Vance Chronicles Theme Functions
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set up theme defaults and register WordPress features.
 */
function ev_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Menu', 'eleanor-vance' ),
			'footer'  => __( 'Footer Archive Menu', 'eleanor-vance' ),
		)
	);
}
add_action( 'after_setup_theme', 'ev_theme_setup' );

/**
 * Enqueue Google Fonts, Tailwind CSS, theme stylesheet, and interactive JS.
 */
function ev_enqueue_assets() {
	wp_enqueue_style(
		'ev-google-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'ev-theme-style',
		get_stylesheet_uri(),
		array( 'ev-google-fonts' ),
		'1.3.1'
	);

	wp_enqueue_script(
		'ev-tailwind-cdn',
		'https://cdn.tailwindcss.com?plugins=forms,container-queries',
		array(),
		null,
		false
	);

	wp_add_inline_script(
		'ev-tailwind-cdn',
		"tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { serif: ['Playfair Display', 'Georgia', 'serif'], sans: ['Manrope', 'system-ui', 'sans-serif'] } } } };"
	);

	wp_enqueue_script(
		'ev-theme-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		'1.2.0',
		true
	);

	wp_localize_script(
		'ev-theme-script',
		'evThemeData',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'dispatchNonce'=> wp_create_nonce( 'ev_dispatch_nonce' ),
			'contactNonce' => wp_create_nonce( 'ev_contact_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ev_enqueue_assets' );

/**
 * AJAX Handler: Forest Dispatch Newsletter Subscription.
 */
function ev_handle_dispatch_subscribe() {
	check_ajax_referer( 'ev_dispatch_nonce', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please provide a valid email address.', 'eleanor-vance' ) ), 400 );
	}

	$subscribers = get_option( 'ev_dispatch_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}

	if ( ! in_array( $email, $subscribers, true ) ) {
		$subscribers[] = $email;
		update_option( 'ev_dispatch_subscribers', $subscribers, false );
	}

	wp_send_json_success(
		array(
			'email'   => $email,
			'message' => __( 'The lantern is lit. You are now subscribed to the Forest Dispatch.', 'eleanor-vance' ),
		)
	);
}
add_action( 'wp_ajax_ev_dispatch_subscribe', 'ev_handle_dispatch_subscribe' );
add_action( 'wp_ajax_nopriv_ev_dispatch_subscribe', 'ev_handle_dispatch_subscribe' );

/**
 * AJAX Handler: Write to Eleanor Correspondence Form.
 */
function ev_handle_contact_submit() {
	check_ajax_referer( 'ev_contact_nonce', 'nonce' );

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$topic   = isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : 'Reader Letter';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
		wp_send_json_error( array( 'message' => __( 'Please complete all required fields.', 'eleanor-vance' ) ), 400 );
	}

	$admin_email = get_option( 'admin_email' );
	$subject     = sprintf( '[%s] %s from %s', get_bloginfo( 'name' ), $topic, $name );
	$body        = sprintf( "Name: %s\nEmail: %s\nTopic: %s\n\nMessage:\n%s", $name, $email, $topic, $message );
	$headers     = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	wp_mail( $admin_email, $subject, $body, $headers );

	wp_send_json_success(
		array(
			'message' => __( 'Your letter has been sealed and dispatched to the Highland Studio.', 'eleanor-vance' ),
		)
	);
}
add_action( 'wp_ajax_ev_contact_submit', 'ev_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_ev_contact_submit', 'ev_handle_contact_submit' );

/**
 * Local hero background video, when the theme file is present.
 *
 * @return string
 */
function ev_hero_video_uri() {
	$relative = '/assets/video/hero-forest.mp4';
	$path     = get_template_directory() . $relative;

	if ( ! file_exists( $path ) ) {
		return '';
	}

	return get_template_directory_uri() . $relative;
}

/**
 * Helper: Structured Chronicles Books Data (can also be replaced with a Custom Post Type).
 */
function ev_get_chronicles_books() {
	return array(
		array(
			'id'            => 'whispering-oak',
			'volume'        => 'BOOK I',
			'series'        => 'Chronicles of Eldenmere',
			'title'         => 'The Whispering Oak',
			'pages'         => '384',
			'format'        => 'Hardcover · Audio',
			'price'         => '$26.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 220,
			'cover_url'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDjAzVSiao69fQnn3_E1k07Ij8zXt2WNuO-KdX0-WM2X9PGx6Y1cqjw04BJ8H896ApgRbMPbT1H6G1jnnCi6Firn9Qbzq-xHrvtH-wNyVgtvLr6253NrE6ftWb5XzeBVqTL4f-KVOXb-7lKmWRacT4xT_OeriKIiiQsaCT6ppou_FwT4pzWeyjJlARhHLW8nyngB2dvoGTvqVWpP0h1CqUqaUBzgMUaJDmForMCc60',
			'synopsis'      => 'When a forgotten brass key surfaces beneath the roots of the ancient Whispering Oak, an apprentice cartographer named Mira Quill must cross into a twilight realm where memories are traded like gold.',
			'transcript'    => 'Every tree remembers the name of the first traveler who rested beneath its boughs—and the brass key in Mira’s pocket hummed with three centuries of unspoken promises.',
			'chapter_title' => 'Chapter I · The Key Beneath the Moss',
			'excerpt'       => 'Rain fell in thin silver threads across the slate rooftops of Oakhaven, drumming softly against the brass astrolabe bolted to Mira Quill’s drafting desk. Before her lay six unfinished surveys of the Western Ridges—and one blank square of vellum where no surveyor had ever returned with clean ink.',
		),
		array(
			'id'            => 'bells-of-silvermere',
			'volume'        => 'BOOK II',
			'series'        => 'Chronicles of Eldenmere',
			'title'         => 'Bells of Silvermere',
			'pages'         => '448',
			'format'        => 'Hardcover · Audio',
			'price'         => '$28.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 246.94,
			'cover_url'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuChvLcdzWu_HhFB5HMwn1bdUUo96LhtrbxawIvsZt8rImuPNXIOhYqatKcqDu_rZwhQQSqc1xz0lkVm9fe80Rq5jTx3_e9ugXnDeuCKzWx2jAjgyo1q2HcDFBRMlARrMCzT_yzIgVW9TuXbeUyRJMdQP2ciTWhROtKGH59xvNQB0-GHuKJRbjZPP_AP7C8u5J4MFMXtimw9Ra76P9IqwWyfZTeaX8Bob4j2fNACbzA',
			'synopsis'      => 'Across the reflective expanse of Silvermere, submerged bronze bells toll on their own accord. A twilight alchemist must row into the fog with an amber lantern to renegotiate a treaty made with water spirits centuries ago.',
			'transcript'    => 'Six fathoms down, the drowned spire rang once—a slow bronze sigh that rippled the dark mirror of Silvermere from shore to reed-bed.',
			'chapter_title' => 'Chapter I · Where Bronze Sleeps',
			'excerpt'       => 'No oar was permitted to break the surface of Silvermere after dusk without a lantern lit from ember-wax. Lumen Vale adjusted her round brass spectacles, balanced the cedar skiff with one boot on the gunwale, and lowered the storm-glass wick.',
		),
		array(
			'id'            => 'starlit-conservatory',
			'volume'        => 'BOOK III',
			'series'        => 'Chronicles of Eldenmere',
			'title'         => 'The Starlit Conservatory',
			'pages'         => '512',
			'format'        => 'Hardcover · Audio',
			'price'         => '$29.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 261.63,
			'cover_url'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCILVXbrm_AMj0OLzzF1nzJZEkAADpWPVYHFbG-1CevV1e1wZCLVgvPSkjEJ0T8GHgrwDPHXjW50w_gqWPi1NGKrEKSCvKzPHp0MMz-H_dBnJMDUHDbmTjPBhrFG21VAziCTI-VW_TUL0lF1tqA2gs-GOl2bMX0s-_CeSMatCDV3Jk7UURWVZLpmUV3SAkut6NnXoxcxBd8x0nM-TxWZEWJX0qmOyZN_QmektTajVs',
			'synopsis'      => 'As a long frost settles over the mountain observatory, the final threads of prophecy converge. The cartographer and the alchemist must assemble the fractured constellation wheel before darkness erases the forest.',
			'transcript'    => 'Above the frosted glass dome of the High Astrarium, the winter stars rotated out of measure—waiting for one missing gear of gilded oak.',
			'chapter_title' => 'Chapter I · Glass Under Winter Stars',
			'excerpt'       => 'Frost crept across the leaded panes of the High Astrarium in delicate fern-patterns, blurring the mountain horizon into pale silver. At the center of the stone rotunda, the great brass armillary sphere stood motionless.',
		),
	);
}
