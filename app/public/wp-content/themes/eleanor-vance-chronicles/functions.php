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
 * Use a hyphen in the browser title.
 */
function ev_title_separator() {
	return '-';
}
add_filter( 'document_title_separator', 'ev_title_separator', 99 );

/**
 * Keep the browser title on a plain hyphen.
 */
function ev_plain_title_dashes( $title ) {
	return str_replace( array( '—', '–' ), '-', $title );
}
add_filter( 'document_title', 'ev_plain_title_dashes', 99 );

/**
 * Publish the About page once, then remember its ID.
 */
function ev_ensure_about_page() {
	$stored = (int) get_option( 'ev_about_page_id' );
	if ( $stored ) {
		$page = get_post( $stored );
		if ( $page && 'page' === $page->post_type && 'publish' === $page->post_status ) {
			return;
		}
	}

	$existing = get_page_by_path( 'about' );
	if ( $existing instanceof WP_Post ) {
		update_option( 'ev_about_page_id', (int) $existing->ID );
		return;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => __( 'About', 'eleanor-vance' ),
			'post_name'    => 'about',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		),
		true
	);

	if ( ! is_wp_error( $page_id ) && $page_id ) {
		update_option( 'ev_about_page_id', (int) $page_id );
	}
}
add_action( 'init', 'ev_ensure_about_page' );

/**
 * Permalink for the About page.
 *
 * @return string
 */
function ev_about_url() {
	$page_id = (int) get_option( 'ev_about_page_id' );
	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/about/' );
}

/**
 * Publish a theme page once, then remember its ID.
 *
 * @param string $slug   Page slug.
 * @param string $title  Page title.
 * @param string $option Option name.
 */
function ev_ensure_theme_page( $slug, $title, $option ) {
	$stored = (int) get_option( $option );
	if ( $stored ) {
		$page = get_post( $stored );
		if ( $page && 'page' === $page->post_type && 'publish' === $page->post_status && $slug === $page->post_name ) {
			return;
		}
	}

	$existing = get_page_by_path( $slug );
	if ( $existing instanceof WP_Post && 'publish' === $existing->post_status ) {
		update_option( $option, (int) $existing->ID );
		return;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		),
		true
	);

	if ( ! is_wp_error( $page_id ) && $page_id ) {
		update_option( $option, (int) $page_id );
	}
}

/**
 * Publish Books and Contact so each menu item has a page.
 */
function ev_ensure_site_pages() {
	ev_ensure_theme_page( 'books', __( 'Books', 'eleanor-vance' ), 'ev_books_page_id' );
	ev_ensure_theme_page( 'contact', __( 'Contact', 'eleanor-vance' ), 'ev_contact_page_id' );
}
add_action( 'init', 'ev_ensure_site_pages', 20 );

/**
 * Permalink for a stored theme page.
 *
 * @param string $option Option name.
 * @param string $slug   Fallback slug.
 * @return string
 */
function ev_theme_page_url( $option, $slug ) {
	$page_id = (int) get_option( $option );
	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/' . $slug . '/' );
}

/**
 * Permalink for the Books page.
 *
 * @return string
 */
function ev_books_url() {
	return ev_theme_page_url( 'ev_books_page_id', 'books' );
}

/**
 * Permalink for the Contact page.
 *
 * @return string
 */
function ev_contact_url() {
	return ev_theme_page_url( 'ev_contact_page_id', 'contact' );
}

/**
 * Which of the four menus matches the current screen.
 *
 * @return string
 */
function ev_current_nav() {
	if ( is_page( 'about' ) ) {
		return 'about';
	}

	if ( is_page( 'books' ) ) {
		return 'books';
	}

	if ( is_page( 'contact' ) ) {
		return 'contact';
	}

	if ( is_front_page() ) {
		return 'home';
	}

	return '';
}

/**
 * The only primary menu: Home, About, Books, Contact.
 *
 * @return array<int,array{id:string,label:string,url:string,current:bool}>
 */
function ev_primary_nav() {
	$current = ev_current_nav();

	return array(
		array(
			'id'      => 'home',
			'label'   => __( 'Home', 'eleanor-vance' ),
			'url'     => home_url( '/' ),
			'current' => 'home' === $current,
		),
		array(
			'id'      => 'about',
			'label'   => __( 'About', 'eleanor-vance' ),
			'url'     => ev_about_url(),
			'current' => 'about' === $current,
		),
		array(
			'id'      => 'books',
			'label'   => __( 'Books', 'eleanor-vance' ),
			'url'     => ev_books_url(),
			'current' => 'books' === $current,
		),
		array(
			'id'      => 'contact',
			'label'   => __( 'Contact', 'eleanor-vance' ),
			'url'     => ev_contact_url(),
			'current' => 'contact' === $current,
		),
	);
}

/**
 * Mark the About screen so navigation can stay in sync.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function ev_about_body_class( $classes ) {
	$current = ev_current_nav();
	if ( $current ) {
		$classes[] = 'ev-page-' . $current;
	}
	return $classes;
}
add_filter( 'body_class', 'ev_about_body_class' );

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
		'1.6.0'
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
		'1.6.1',
		true
	);

	wp_localize_script(
		'ev-theme-script',
		'evThemeData',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'dispatchNonce'=> wp_create_nonce( 'ev_dispatch_nonce' ),
			'contactNonce' => wp_create_nonce( 'ev_contact_nonce' ),
			'aboutUrl'     => ev_about_url(),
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
 * Validate and send a contact letter.
 *
 * @return array{ok:bool,message:string}
 */
function ev_process_contact_request() {
	if ( ! empty( $_POST['company'] ) ) {
		return array(
			'ok'      => true,
			'message' => __( 'Your letter has been sealed and dispatched to the Highland Studio.', 'eleanor-vance' ),
		);
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$topic   = isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $topic ) {
		$topic = __( 'Reader Letter', 'eleanor-vance' );
	}

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		return array(
			'ok'      => false,
			'message' => __( 'Please complete all required fields.', 'eleanor-vance' ),
		);
	}

	if ( strlen( $name ) > 120 || strlen( $topic ) > 160 || strlen( $message ) > 5000 ) {
		return array(
			'ok'      => false,
			'message' => __( 'Please shorten the letter and try again.', 'eleanor-vance' ),
		);
	}

	$admin_email = sanitize_email( (string) get_option( 'admin_email' ) );
	$subject     = sprintf( '[%s] %s from %s', get_bloginfo( 'name' ), $topic, $name );
	$body        = sprintf( "Name: %s\nEmail: %s\nTopic: %s\n\nMessage:\n%s", $name, $email, $topic, $message );
	$headers     = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = is_email( $admin_email ) ? wp_mail( $admin_email, $subject, $body, $headers ) : false;
	if ( ! $sent ) {
		return array(
			'ok'      => false,
			'message' => __( 'The letter could not be sent just now. Please try again in a moment.', 'eleanor-vance' ),
		);
	}

	return array(
		'ok'      => true,
		'message' => __( 'Your letter has been sealed and dispatched to the Highland Studio.', 'eleanor-vance' ),
	);
}

/**
 * AJAX Handler: Write to Eleanor Correspondence Form.
 */
function ev_handle_contact_submit() {
	check_ajax_referer( 'ev_contact_nonce', 'nonce' );

	$result = ev_process_contact_request();
	if ( empty( $result['ok'] ) ) {
		wp_send_json_error( array( 'message' => $result['message'] ), 400 );
	}

	wp_send_json_success( array( 'message' => $result['message'] ) );
}
add_action( 'wp_ajax_ev_contact_submit', 'ev_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_ev_contact_submit', 'ev_handle_contact_submit' );

/**
 * Non-JavaScript contact form submission.
 */
function ev_handle_contact_post() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ev_contact_nonce' ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '0', ev_contact_url() ) );
		exit;
	}

	$result = ev_process_contact_request();
	wp_safe_redirect( add_query_arg( 'sent', empty( $result['ok'] ) ? '0' : '1', ev_contact_url() ) );
	exit;
}
add_action( 'admin_post_nopriv_ev_contact_submit', 'ev_handle_contact_post' );
add_action( 'admin_post_ev_contact_submit', 'ev_handle_contact_post' );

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
			'volume'        => 'Book I',
			'series'        => 'Chronicles of Eldenmere',
			'title'         => 'The Whispering Oak',
			'pages'         => '384',
			'published'     => '2024',
			'isbn'          => '978-1-914820-01-4',
			'format'        => 'Hardcover · Audio',
			'price'         => '$26.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 220,
			'cover_url'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDjAzVSiao69fQnn3_E1k07Ij8zXt2WNuO-KdX0-WM2X9PGx6Y1cqjw04BJ8H896ApgRbMPbT1H6G1jnnCi6Firn9Qbzq-xHrvtH-wNyVgtvLr6253NrE6ftWb5XzeBVqTL4f-KVOXb-7lKmWRacT4xT_OeriKIiiQsaCT6ppou_FwT4pzWeyjJlARhHLW8nyngB2dvoGTvqVWpP0h1CqUqaUBzgMUaJDmForMCc60',
			'synopsis'      => 'When a forgotten brass key surfaces beneath the roots of the ancient Whispering Oak, an apprentice cartographer named Mira Quill must cross into a twilight realm where memories are traded like gold.',
			'transcript'    => 'Every tree remembers the name of the first traveler who rested beneath its boughs - and the brass key in Mira’s pocket hummed with three centuries of unspoken promises.',
			'chapter_title' => 'Chapter I · The Key Beneath the Moss',
			'excerpt'       => 'Rain fell in thin silver threads across the slate rooftops of Oakhaven, drumming softly against the brass astrolabe bolted to Mira Quill’s drafting desk.',
			'chapter'       => array(
				'Rain fell in thin silver threads across the slate rooftops of Oakhaven, drumming softly against the brass astrolabe bolted to Mira Quill’s drafting desk. Before her lay six unfinished surveys of the Western Ridges - and one blank square of vellum where no surveyor had ever returned with clean ink.',
				'She turned the small tarnished key between her thumb and forefinger. Found tangled in the wind-felled roots of the oldest oak in the Shire, its bow was wrought in the shape of two interlocking crescent leaves. Whenever lantern light grazed its teeth, faint hairline markings seemed to shift, as though the metal itself were trying to sketch a compass rose.',
				'“A door without a hinge,” her master had muttered before vanishing into the mist last autumn, “only opens when you forget which direction home lies.” Mira extinguished the tallow candle, slipped the key into her oilskin satchel, and stepped out toward the tree line where the lanterns already burned amber in the fog.',
			),
			'editions'      => array(
				array(
					'name'   => 'Deluxe Foil Hardcover',
					'price'  => '$26.99',
					'detail' => 'Emerald cloth binding, gilded edges, ribbon marker & fold-out map',
				),
				array(
					'name'   => 'Unabridged Audiobook',
					'price'  => '$19.99',
					'detail' => '11h 42m narrated by Morven Christie with original Celtic harp score',
				),
				array(
					'name'   => 'Illustrated Ebook Edition',
					'price'  => '$12.99',
					'detail' => 'DRM-free EPUB with full-color botanical chapter plates',
				),
			),
		),
		array(
			'id'            => 'bells-of-silvermere',
			'volume'        => 'Book II',
			'series'        => 'Chronicles of Eldenmere',
			'title'         => 'Bells of Silvermere',
			'pages'         => '448',
			'published'     => '2024',
			'isbn'          => '978-1-914820-02-1',
			'format'        => 'Hardcover · Audio',
			'price'         => '$28.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 246.94,
			'cover_url'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuChvLcdzWu_HhFB5HMwn1bdUUo96LhtrbxawIvsZt8rImuPNXIOhYqatKcqDu_rZwhQQSqc1xz0lkVm9fe80Rq5jTx3_e9ugXnDeuCKzWx2jAjgyo1q2HcDFBRMlARrMCzT_yzIgVW9TuXbeUyRJMdQP2ciTWhROtKGH59xvNQB0-GHuKJRbjZPP_AP7C8u5J4MFMXtimw9Ra76P9IqwWyfZTeaX8Bob4j2fNACbzA',
			'synopsis'      => 'Across the reflective expanse of Silvermere, submerged bronze bells toll on their own accord. A twilight alchemist must row into the fog with an amber lantern to renegotiate a treaty made with water spirits centuries ago.',
			'transcript'    => 'Six fathoms down, the drowned spire rang once - a slow bronze sigh that rippled the dark mirror of Silvermere from shore to reed-bed.',
			'chapter_title' => 'Chapter I · Where Bronze Sleeps',
			'excerpt'       => 'No oar was permitted to break the surface of Silvermere after dusk without a lantern lit from ember-wax.',
			'chapter'       => array(
				'No oar was permitted to break the surface of Silvermere after dusk without a lantern lit from ember-wax. Lumen Vale adjusted her round brass spectacles, balanced the cedar skiff with one boot on the gunwale, and lowered the storm-glass wick until the flame stood no taller than a thumb.',
				'The lake gave nothing back but her own lantern, stretched thin as a coin. Then, six fathoms down, the drowned spire rang once - a slow bronze sigh that lifted a ring of ripples from shore to reed-bed. The pact was awake, and it had heard her name.',
				'She shipped the oars and let the skiff drift toward the sound. In the bow, the amber lantern warmed the fog to the color of old honey. Somewhere beneath the keel, a bell the size of a chapel door turned on its hook and waited to be answered.',
			),
			'editions'      => array(
				array(
					'name'   => 'Deluxe Foil Hardcover',
					'price'  => '$28.99',
					'detail' => 'Lake-blue cloth, silver-gilt edges, ribbon marker & tide chart',
				),
				array(
					'name'   => 'Unabridged Audiobook',
					'price'  => '$21.99',
					'detail' => '13h 05m narrated by Morven Christie with bronze-bell score',
				),
				array(
					'name'   => 'Illustrated Ebook Edition',
					'price'  => '$14.99',
					'detail' => 'DRM-free EPUB with full-color plates of the sunken spire',
				),
			),
		),
		array(
			'id'            => 'starlit-conservatory',
			'volume'        => 'Book III',
			'series'        => 'Chronicles of Eldenmere',
			'title'         => 'The Starlit Conservatory',
			'pages'         => '512',
			'published'     => '2025',
			'isbn'          => '978-1-914820-03-8',
			'format'        => 'Hardcover · Audio',
			'price'         => '$29.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 261.63,
			'cover_url'     => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCILVXbrm_AMj0OLzzF1nzJZEkAADpWPVYHFbG-1CevV1e1wZCLVgvPSkjEJ0T8GHgrwDPHXjW50w_gqWPi1NGKrEKSCvKzPHp0MMz-H_dBnJMDUHDbmTjPBhrFG21VAziCTI-VW_TUL0lF1tqA2gs-GOl2bMX0s-_CeSMatCDV3Jk7UURWVZLpmUV3SAkut6NnXoxcxBd8x0nM-TxWZEWJX0qmOyZN_QmektTajVs',
			'synopsis'      => 'As a long frost settles over the mountain observatory, the final threads of prophecy converge. The cartographer and the alchemist must assemble the fractured constellation wheel before darkness erases the forest.',
			'transcript'    => 'Above the frosted glass dome of the High Astrarium, the winter stars rotated out of measure - waiting for one missing gear of gilded oak.',
			'chapter_title' => 'Chapter I · Glass Under Winter Stars',
			'excerpt'       => 'Frost crept across the leaded panes of the High Astrarium in delicate fern-patterns, blurring the mountain horizon into pale silver.',
			'chapter'       => array(
				'Frost crept across the leaded panes of the High Astrarium in delicate fern-patterns, blurring the mountain horizon into pale silver. At the center of the stone rotunda, the great brass armillary sphere stood motionless, one oak gear missing from its heart.',
				'Elowen Page set the closed chronicle on the reading ledge and listened. Above the frosted dome the winter stars had rotated out of measure. They were waiting, patient as snow, for the gear Mira had sketched and Lumen had not yet cast.',
				'A single candle burned under a glass bell so the draft from the mountains would not take it. Elowen lifted the quill from her hair, dipped it, and wrote the first line of the last prophecy in a hand small enough to fit between the stars.',
			),
			'editions'      => array(
				array(
					'name'   => 'Deluxe Foil Hardcover',
					'price'  => '$29.99',
					'detail' => 'Midnight cloth, star-gilt edges, ribbon marker & sky chart',
				),
				array(
					'name'   => 'Unabridged Audiobook',
					'price'  => '$22.99',
					'detail' => '14h 18m narrated by Morven Christie with glass-harp score',
				),
				array(
					'name'   => 'Illustrated Ebook Edition',
					'price'  => '$14.99',
					'detail' => 'DRM-free EPUB with full-color observatory plates',
				),
			),
		),
	);
}
