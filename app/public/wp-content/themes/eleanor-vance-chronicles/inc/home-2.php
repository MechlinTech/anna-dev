<?php
/**
 * Home 2: "The Chronicles of Eldenmere" landing page.
 *
 * A separate page template (page-home-2.php) that leaves the section-driven Home
 * page untouched. Provides the page, content, body class and assets for it.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current request is the Home 2 page.
 *
 * @return bool
 */
function ev_is_home2() {
	return is_page_template( 'page-home-2.php' ) || is_page( 'home-2' );
}

/**
 * Publish the Home 2 page once and assign its template.
 */
function ev_ensure_home2_page() {
	ev_ensure_theme_page( 'home-2', __( 'Home 2', 'eleanor-vance' ), 'ev_home2_page_id' );

	$page_id = (int) get_option( 'ev_home2_page_id' );
	if ( $page_id && ! get_option( 'ev_home2_template_set' ) ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-home-2.php' );
		update_option( 'ev_home2_template_set', 1 );
	}
}
add_action( 'init', 'ev_ensure_home2_page', 25 );

/**
 * Permalink for the Home 2 page.
 *
 * @return string
 */
function ev_home2_url() {
	return ev_theme_page_url( 'ev_home2_page_id', 'home-2' );
}

/**
 * Mark the Home 2 body so its styles can be scoped.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function ev_home2_body_class( $classes ) {
	if ( ev_is_home2() ) {
		$classes[] = 'eldenmere-page';
	}
	return $classes;
}
add_filter( 'body_class', 'ev_home2_body_class' );

/**
 * Enqueue Home 2 fonts, styles and script (that page only).
 */
function ev_enqueue_home2() {
	if ( ! ev_is_home2() ) {
		return;
	}

	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'ev-home2-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=IM+Fell+English:ital@0;1&family=Cinzel:wght@500&display=swap',
		array(),
		null
	);

	$css = $dir . '/assets/css/home-2.css';
	wp_enqueue_style(
		'ev-home2',
		$uri . '/assets/css/home-2.css',
		array( 'ev-theme-style', 'ev-home2-fonts' ),
		file_exists( $css ) ? (string) filemtime( $css ) : '2.0.0'
	);

	$js = $dir . '/assets/js/home-2.js';
	wp_enqueue_script(
		'ev-home2',
		$uri . '/assets/js/home-2.js',
		array( 'ev-theme-script' ),
		file_exists( $js ) ? (string) filemtime( $js ) : '2.0.0',
		true
	);

	$content = ev_home2_content();
	wp_localize_script(
		'ev-home2',
		'evHome2',
		array(
			'books'   => $content['chronicles']['books'],
			'success' => $content['raven']['success'],
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ev_enqueue_home2', 20 );

/**
 * Image URL from the theme's assets/images folder (empty if missing).
 *
 * @param string $file File name.
 * @return string
 */
function ev_home2_img( $file ) {
	$relative = '/assets/images/' . ltrim( (string) $file, '/' );
	$path     = get_template_directory() . $relative;

	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		return get_template_directory_uri() . $relative;
	}

	return '';
}

/**
 * Content for the Home 2 page.
 *
 * @return array<string,mixed>
 */
function ev_home2_content() {
	static $content = null;

	if ( null !== $content ) {
		return $content;
	}

	$content = array(
		'nav'        => array(
			array( 'href' => '#hollow', 'label' => 'The Hollow' ),
			array( 'href' => '#chronicles', 'label' => 'The Chronicles' ),
			array( 'href' => '#bestiary', 'label' => 'The Bestiary' ),
			array( 'href' => '#nook', 'label' => 'The Storyteller’s Nook' ),
			array( 'href' => '#raven', 'label' => 'Send a Raven' ),
		),
		'hero'       => array(
			'title'     => 'Where forests remember every secret',
			'text'      => 'Step into Eldenmere, where lanterns burn for the brave, old oaks keep whispered pacts, and every creature has a story it has never told.',
			'primary'   => array(
				'label' => 'Begin the Journey',
				'url'   => '#chronicles',
			),
			'secondary' => array(
				'label' => 'Meet the Storyteller',
				'url'   => '#nook',
			),
			'cards'     => array(
				array(
					'title' => 'The Ember Squirrel',
					'image' => ev_home2_img( 'familiar-bramble.png' ),
					'alt'   => 'Squirrel with a cheeky grin',
					'paper' => false,
					'mul'   => false,
				),
				array(
					'title' => 'The Lantern Spider',
					'image' => ev_home2_img( 'familiar-silkwyn.png' ),
					'alt'   => 'Spider in pink ballet shoes on a golden thread',
					'paper' => false,
					'mul'   => false,
				),
				array(
					'title' => 'The Girl with the Tiara',
					'image' => ev_home2_img( 'character-barre.png' ),
					'alt'   => "Barr'e in a polka-dot tunic and tiara",
					'paper' => true,
					'mul'   => true,
				),
			),
		),
		'chronicles' => array(
			'title' => 'The Chronicles of Eldenmere',
			'lede'  => 'Three volumes, bound in moss and gold. Turn the page to open the next.',
			'books' => array(
				array(
					'n' => 'Book One',
					't' => 'The Whispering Oak',
					'b' => 'When a forgotten brass key surfaces beneath the roots of the ancient Whispering Oak, an apprentice cartographer named Mira Quill must cross into a twilight realm where memories are traded like gold.',
					'p' => '$26.99',
					'g' => 'linear-gradient(#1b2b6b,#0f3b2e)',
				),
				array(
					'n' => 'Book Two',
					't' => 'Legends of the Mistwood',
					'b' => 'Across the reflective expanse of Silvermere, submerged bronze bells toll on their own accord. A twilight alchemist must row into the fog with an amber lantern to renegotiate a treaty made with water spirits centuries ago.',
					'p' => '$28.99',
					'g' => 'linear-gradient(#3a2d5c,#1b2a4a)',
				),
				array(
					'n' => 'Book Three',
					't' => 'The Astrarium’s Bloom',
					'b' => 'As a long frost settles over the mountain observatory, the final threads of prophecy converge. The cartographer and the alchemist must assemble the fractured constellation wheel before darkness erases the forest.',
					'p' => '$29.99',
					'g' => 'linear-gradient(#1a2a4a,#0e1a2e)',
				),
			),
		),
		'bestiary'   => array(
			'title' => 'The Bestiary',
			'lede'  => 'Field notes on the folk and creatures you may meet beneath the boughs. Hover a page, and see what stirs.',
			'items' => array(
				array(
					'title'   => 'The Lantern Spider',
					'edition' => 'Eldenmere Bestiary, folio I',
					'text'    => 'It spins its silk from moonlight and hangs it between the oldest trees. Cross a thread gently, and it will tell you which way is true.',
					'image'   => ev_home2_img( 'familiar-silkwyn.png' ),
					'alt'     => 'The Lantern Spider',
					'mul'     => false,
				),
				array(
					'title'   => 'The Ember Squirrel',
					'edition' => 'Eldenmere Bestiary, folio II',
					'text'    => 'Its tail glows like a banked hearth. Mira swears it once carried a spark across a frozen river without letting it go out.',
					'image'   => ev_home2_img( 'familiar-bramble.png' ),
					'alt'     => 'The Ember Squirrel',
					'mul'     => false,
				),
				array(
					'title'   => "Barr'e",
					'edition' => 'Two Lumps of Sugar, folio III',
					'text'    => "Fearless, independent, and determined to make her own choices—the rebellious princess of Freedom.",
					'image'   => ev_home2_img( 'character-barre.png' ),
					'alt'     => "Barr'e, the rebellious princess",
					'mul'     => true,
				),
				array(
					'title'   => 'Raven Voci',
					'edition' => 'Two Lumps of Sugar, folio IV',
					'text'    => 'Quiet by nature, braver than his shy manner suggests—an unlikely hero learning what his future may hold.',
					'image'   => ev_home2_img( 'character-raven-voci.png' ),
					'alt'     => 'Raven Voci, the unlikely hero',
					'mul'     => true,
				),
			),
		),
		'nook'       => array(
			'seal'  => 'E',
			'title' => 'The Storyteller’s Nook',
			'text'  => 'Eleanor Vance writes by lamplight, with a notebook of pressed leaves and a very old kettle. Her tales of Eldenmere grew from walks through quiet woods and the belief that every forest is listening. Replace this note with her own words.',
		),
		'raven'      => array(
			'title'       => 'Send a Raven',
			'lede'        => 'Write your name on the scroll and a raven will bring word of new tales, lantern-lit events, and secret chapters.',
			'placeholder' => 'you@yourhollow.com',
			'button'      => 'Send the Raven',
			'label'       => 'Your email',
			'success'     => 'Your raven has taken flight. Watch the sky.',
		),
		'footer'     => '© Eleanor Vance · Told beneath the Whispering Oak',
	);

	return $content;
}
