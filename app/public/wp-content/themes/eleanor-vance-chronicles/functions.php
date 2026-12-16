<?php
/**
 * Eleanor Vance Chronicles Theme Functions
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Page sections: registry and rendering, plus the admin screens that manage them.
require_once get_template_directory() . '/inc/sections.php';
require_once get_template_directory() . '/inc/admin-sections.php';
require_once get_template_directory() . '/inc/woocommerce.php';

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
 * Public brand name shown in nav, footer, and copyright.
 *
 * @return string
 */
function ev_site_brand_name() {
	return 'David Lee Schary';
}

/**
 * Public brand tagline under the lockup.
 *
 * @return string
 */
function ev_site_tagline() {
	return 'Two Lumps of Sugar';
}

/**
 * Prefer the brand name wherever WordPress asks for the site title on the front end.
 *
 * @param string $name Current site title.
 * @return string
 */
function ev_filter_site_brand_name( $name ) {
	if ( is_admin() ) {
		return $name;
	}

	return ev_site_brand_name();
}
add_filter( 'pre_option_blogname', 'ev_filter_site_brand_name' );

/**
 * Theme brand logo URL (nav + footer circular mark).
 *
 * @return string
 */
function ev_theme_logo_url() {
	$path = get_template_directory() . '/assets/images/site-logo.png';
	if ( ! file_exists( $path ) ) {
		return '';
	}

	return get_template_directory_uri() . '/assets/images/site-logo.png?ver=' . (string) filemtime( $path );
}

/**
 * Theme brand wordmark URL (gold “David Lee Schary” lockup).
 *
 * @return string
 */
function ev_theme_wordmark_url() {
	$path = get_template_directory() . '/assets/images/site-wordmark.png';
	if ( ! file_exists( $path ) ) {
		return '';
	}

	return get_template_directory_uri() . '/assets/images/site-wordmark.png?ver=' . (string) filemtime( $path );
}

/**
 * Permalink for the Shop entry (About was renamed; Shop points at Books).
 *
 * @return string
 */
function ev_shop_url() {
	return ev_books_url();
}

/**
 * Legacy About URL helper — now resolves to Shop/Books.
 *
 * @return string
 */
function ev_about_url() {
	return ev_shop_url();
}

/**
 * Send legacy About (and optional Shop) URLs to the Books page.
 */
function ev_redirect_about_to_shop() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	if ( is_page( 'about' ) || is_page( 'shop' ) ) {
		wp_safe_redirect( ev_books_url(), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ev_redirect_about_to_shop', 1 );

/**
 * Keep the stored About page titled Shop for clarity in WP admin.
 */
function ev_rename_about_page_to_shop() {
	if ( get_option( 'ev_about_renamed_to_shop' ) ) {
		return;
	}

	$page_id = (int) get_option( 'ev_about_page_id' );
	if ( ! $page_id ) {
		$existing = get_page_by_path( 'about' );
		$page_id  = $existing instanceof WP_Post ? (int) $existing->ID : 0;
	}

	if ( $page_id ) {
		wp_update_post(
			array(
				'ID'         => $page_id,
				'post_title' => __( 'Shop', 'eleanor-vance' ),
			)
		);
	}

	update_option( 'ev_about_renamed_to_shop', 1, false );
}
add_action( 'init', 'ev_rename_about_page_to_shop', 30 );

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
 * Publish Books, Characters and Contact so each menu item has a page.
 */
function ev_ensure_site_pages() {
	ev_ensure_theme_page( 'books', __( 'Books', 'eleanor-vance' ), 'ev_books_page_id' );
	ev_ensure_theme_page( 'characters', __( 'Characters', 'eleanor-vance' ), 'ev_characters_page_id' );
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
 * Permalink for the Characters page.
 *
 * @return string
 */
function ev_characters_url() {
	return ev_theme_page_url( 'ev_characters_page_id', 'characters' );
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
	if ( is_page( 'characters' ) ) {
		return 'characters';
	}

	if ( is_page( 'books' ) || is_page( 'about' ) || is_page( 'shop' ) || ( function_exists( 'is_product' ) && is_product() ) ) {
		return 'shop';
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
 * The only primary menu: Home, Shop, Characters, Contact.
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
			'id'      => 'shop',
			'label'   => __( 'Shop', 'eleanor-vance' ),
			'url'     => ev_shop_url(),
			'current' => 'shop' === $current,
		),
		array(
			'id'      => 'characters',
			'label'   => __( 'Characters', 'eleanor-vance' ),
			'url'     => ev_characters_url(),
			'current' => 'characters' === $current,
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

// Home 2 page (Eldenmere landing page template). Needs ev_ensure_theme_page() and ev_theme_page_url() above.
require_once get_template_directory() . '/inc/home-2.php';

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
		file_exists( get_stylesheet_directory() . '/style.css' ) ? (string) filemtime( get_stylesheet_directory() . '/style.css' ) : '2.0.1'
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
		"tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { serif: ['Playfair Display', 'Georgia', 'serif'], sans: ['Playfair Display', 'Georgia', 'serif'] } } } };"
	);

	wp_enqueue_script(
		'ev-theme-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		file_exists( get_template_directory() . '/assets/js/theme.js' ) ? (string) filemtime( get_template_directory() . '/assets/js/theme.js' ) : '2.0.1',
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
 * Helper: Structured Chronicles Books Data (can also be replaced with a Custom Post Type).
 */
function ev_get_chronicles_books() {
	return array(
		array(
			'id'            => 'whispering-oak',
			'volume'        => 'Book One',
			'series'        => 'Two Lumps of Sugar',
			'title'         => 'Two Lumps of Sugar: Expect the Unexpected',
			'author'        => 'David Lee Schary',
			'pages'         => '384',
			'published'     => '2024',
			'isbn'          => '978-1-914820-01-4',
			'format'        => 'Hardcover · Audio',
			'price'         => '$26.99 Deluxe Hardcover',
			'narrator'      => 'Morven Christie',
			'chord_hz'      => 220,
			'cover_token'   => 'theme:images/book-two-lumps-coloring.gif',
			'cover_url'     => get_template_directory_uri() . '/assets/images/book-two-lumps-coloring.gif',
			// Product modal stays on the static clear cover (no GIF animation).
			'modal_cover_url' => get_template_directory_uri() . '/assets/images/book-two-lumps-clear.png',


			'synopsis'      => "In the Kingdom of Freedom, a princess wants a way out. A quiet boy is being prepared for a future he knows nothing about. And an ancient enemy has been waiting centuries for the right moment.\n\nThirteen-year-old Barr’e has little patience for being told what to do. Fearless, independent, and fiercely rebellious, she longs to escape the restrictions of royal life. Confined to a guarded room with the spirited Scarlett for company, she searches for freedom—and discovers that her kingdom has far more to hide than she ever imagined.\n\nRaven’s life could hardly be more different. Adopted at birth and raised by Elroy, he is shy, thoughtful, and unaware that his upbringing has been quietly preparing him to become a leader. When destiny draws him and Barr’e together, powerful forces threaten to keep them apart.\n\nA mysterious book, long-buried betrayals, and a thousand-year-old prophecy lead them toward an adventure filled with curious creatures, unexpected allies, and deadly challenges. As an ancient evil threatens Freedom, finding the truth may be just as dangerous as facing the enemy.\n\nBarr’e must risk more than her own freedom to protect her friends and the kingdom. But with secrets reaching deep into the past, how can she know whom to trust?\n\nEnter the world of Two Lumps of Sugar, where wonder invites you closer, danger waits around the corner, and you can always expect the unexpected.",
			'transcript'    => 'Enter the world of Two Lumps of Sugar, where wonder invites you closer, danger waits around the corner, and you can always expect the unexpected.',
			'chapter_title' => 'Chapter One · The Missing Princess',
			'excerpt'       => 'The termatis buzzed through the empty room, wings vibrating against stone. She had perhaps an hour before the shapeshifting spell unraveled and revealed her true self.',
			'chapter'       => array(
				'The termatis buzzed through the empty room, wings vibrating against stone. She had perhaps an hour before the shapeshifting spell unraveled and revealed her true self. Three transformations in one night: the firebird whose blazing wings could outrun the fiercest winter storm, the stone-skinned gorgon whose silent step carried her past the castle guards, now the thumb-sized termatis, whose diamond jaws could chew through solid stone. Each shift costing more than the last.',
				'Chessa did not have patience for cost.',
				'Shapeshifting was only one of her talents, and hardly the most dangerous. Over the centuries she had been called a witch, a sorceress, and considerably worse. Chessa preferred not to concern herself with labels. Good and evil were such tiresome little judgments, usually made by people who lacked the imagination to be either one properly.',
				'She had lived long enough to be feared by those who knew her name and underestimated by those who did not. Both suited her. Fear made people careless. So did ignorance.',
				'Tonight, however, neither was helping her find what she had come for.',
				'She landed on the wooden nightstand beside the empty bed. The princess had been here within the day; the scent of young magic still clung to the linens. Chessa needed only a few words, perhaps a spell, some small confirmation of what the child knew. Enough to act upon. Instead, she found absence, and absence made her furious. She dropped to the floor, shifting back into her own form. She struck the nightstand. It shattered. Splinters rained across stone, and something else fell with them: torn pages, edges ragged, covered in a girl’s hurried script.',
				'Chessa caught them before they touched the floor. Her reflexes had not failed her.',
				'I fear that my enemies may find me and steal my memories, perhaps more. This is the only way I know how to preserve what I know to be true. If you are reading this and I am no longer myself, or I am no longer here, read every word. The key is somewhere in this castle. It wouldn’t be hidden in the obvious places. Somewhere a princess wouldn’t go. The dungeons? The turret atop the West Tower? The room where they keep the dead kings’ bones? What did it matter where the key was if I couldn’t escape this room?',
				'Chessa read the letter twice. Then she smiled, and her smile was worse than her anger.',
				'She summoned flame from the dead flesh she had traded centuries before for the magic of immortality. The pages blackened, curled, turned to ash in her palms. She opened her hands and let the wind take what remained.',
				'She did not see the ashes drift beneath the bed. She did not see them gather, reattach, become whole again. The journal’s preservation charm was older than Chessa’s magic, built from a different bargain entirely: the protection of truth against those who would steal it.',
				'Chessa moved to the window. The storm waited, eager to carry her. She dove into the wind, transformed mid-fall into the two-headed golden eagletross, and rode the clouds back toward Darkmoon. The girl was searching for a key. Good. Let her search. Let her find it, even. The prophecy would unravel either way. Chessa had waited centuries before. Time was her greatest weapon.',
				'The storm swallowed her. Beneath the bed, the pages lay undamaged, their ink still wet with secrets that could not be burned away.',
			),
			'editions'      => array(
				array(
					'name'   => 'Deluxe Hardcover',
					'price'  => '$26.99',
					'detail' => 'Hardcover edition · Expect the Unexpected',
				),
				array(
					'name'   => 'Unabridged Audiobook',
					'price'  => '$19.99',
					'detail' => 'Narrated edition with original score',
				),
				array(
					'name'   => 'Ebook Edition',
					'price'  => '$12.99',
					'detail' => 'DRM-free digital edition',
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
			'cover_token'   => 'theme:images/book-bells-of-silvermere.jpg',
			'cover_url'     => get_template_directory_uri() . '/assets/images/book-bells-of-silvermere.jpg',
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
			'cover_token'   => 'theme:images/book-starlit-conservatory.jpg',
			'cover_url'     => get_template_directory_uri() . '/assets/images/book-starlit-conservatory.jpg',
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

/**
 * Book ID shown on Shop / Home feature (single active volume).
 *
 * @return string
 */
function ev_active_shop_book_id() {
	return 'whispering-oak';
}

/**
 * Books available in the Shop (currently a single volume).
 *
 * @return array<int,array<string,mixed>>
 */
function ev_get_shop_books() {
	$active = ev_active_shop_book_id();
	$books  = array();

	foreach ( ev_get_chronicles_books() as $book ) {
		if ( isset( $book['id'] ) && $active === $book['id'] ) {
			$books[] = $book;
		}
	}

	return $books;
}
