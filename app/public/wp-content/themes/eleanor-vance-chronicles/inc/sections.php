<?php
/**
 * Page sections: registry, defaults, sanitising and front-end rendering.
 *
 * The Home and Characters pages are built from an ordered list of sections that the
 * client manages under "Page Sections" in the WordPress admin. The registry below is the
 * single source of truth: it drives the admin form, the sanitising and the defaults.
 *
 * Image and video values are stored as a URL (or a `theme:` token that points at a file
 * shipped inside this theme, so defaults keep working on any domain) plus an optional
 * attachment ID from the Media Library.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pages that are built from sections, with the section types each one accepts.
 *
 * @return array<string,array<string,mixed>>
 */
function ev_section_pages() {
	return array(
		'home'       => array(
			'label'  => __( 'Home', 'eleanor-vance' ),
			'option' => 'ev_sections_home',
			'types'  => array( 'hero', 'gif', 'feature', 'character', 'intro', 'catalog' ),
		),
		'characters' => array(
			'label'  => __( 'Characters', 'eleanor-vance' ),
			'option' => 'ev_sections_characters',
			'types'  => array( 'banner', 'intro', 'character', 'feature' ),
		),
	);
}

/**
 * Public URL of a managed page.
 *
 * @param string $page Page key.
 * @return string
 */
function ev_section_page_url( $page ) {
	return 'characters' === $page ? ev_characters_url() : home_url( '/' );
}

/**
 * Books that a "Feature row" can open in the order dialog.
 *
 * @return array<string,string>
 */
function ev_book_choices() {
	$choices = array( '' => __( 'None (use the custom link below)', 'eleanor-vance' ) );
	foreach ( ev_get_chronicles_books() as $book ) {
		$choices[ $book['id'] ] = $book['title'];
	}

	return $choices;
}

/**
 * Section type definitions. Field types: text, textarea, link, image, video, select.
 *
 * @return array<string,array<string,mixed>>
 */
function ev_section_types() {
	$side = array(
		'auto'  => __( 'Automatic (alternates down the page)', 'eleanor-vance' ),
		'right' => __( 'Image on the right', 'eleanor-vance' ),
		'left'  => __( 'Image on the left', 'eleanor-vance' ),
	);

	$anchor = array(
		'type'    => 'text',
		'label'   => __( 'Anchor ID (optional)', 'eleanor-vance' ),
		'help'    => __( 'Lets a link jump to this section, for example #my-section. Letters, numbers and hyphens only.', 'eleanor-vance' ),
		'heading' => __( 'Advanced', 'eleanor-vance' ),
	);

	return array(
		'hero'      => array(
			'label'   => __( 'Hero', 'eleanor-vance' ),
			'icon'    => 'cover-image',
			'desc'    => __( 'Large opening section with a headline, buttons and an atmospheric background video.', 'eleanor-vance' ),
			'summary' => 'headline',
			'fields'  => array(
				'headline'   => array(
					'type'  => 'text',
					'label' => __( 'Headline', 'eleanor-vance' ),
				),
				'highlight'  => array(
					'type'  => 'text',
					'label' => __( 'Highlighted words (shown in gold italics after the headline)', 'eleanor-vance' ),
				),
				'subtitle'   => array(
					'type'  => 'textarea',
					'label' => __( 'Subtitle', 'eleanor-vance' ),
				),
				'btn1_label' => array(
					'type'    => 'text',
					'label'   => __( 'Primary button text', 'eleanor-vance' ),
					'heading' => __( 'Buttons', 'eleanor-vance' ),
				),
				'btn1_url'   => array(
					'type'  => 'link',
					'label' => __( 'Primary button link', 'eleanor-vance' ),
					'help'  => __( 'A full URL, or one of: #section-id, [home], [about], [characters], [books], [contact].', 'eleanor-vance' ),
				),
				'btn2_label' => array(
					'type'  => 'text',
					'label' => __( 'Secondary button text', 'eleanor-vance' ),
				),
				'btn2_url'   => array(
					'type'  => 'link',
					'label' => __( 'Secondary button link', 'eleanor-vance' ),
				),
				'bg_image'   => array(
					'type'    => 'image',
					'label'   => __( 'Background image (also the video poster)', 'eleanor-vance' ),
					'size'    => 'full',
					'heading' => __( 'Background', 'eleanor-vance' ),
				),
				'bg_video'   => array(
					'type'  => 'video',
					'label' => __( 'Background video (MP4, optional)', 'eleanor-vance' ),
				),
				'anchor'     => $anchor,
			),
		),
		'gif'       => array(
			'label'   => __( 'Familiar GIF showcase', 'eleanor-vance' ),
			'icon'    => 'images-alt2',
			'desc'    => __( 'Three animated familiar sections shown just after the hero.', 'eleanor-vance' ),
			'summary' => 'title',
			'fields'  => array(
				'label'        => array(
					'type'  => 'text',
					'label' => __( 'Eyebrow label', 'eleanor-vance' ),
				),
				'title'        => array(
					'type'  => 'text',
					'label' => __( 'Title', 'eleanor-vance' ),
				),
				'text'         => array(
					'type'  => 'textarea',
					'label' => __( 'Supporting text', 'eleanor-vance' ),
				),
				'frame_1'      => array(
					'type'    => 'image',
					'label'   => __( 'Familiar 1 GIF / image', 'eleanor-vance' ),
					'size'    => 'full',
					'heading' => __( 'Familiar 1', 'eleanor-vance' ),
				),
				'frame_1_name' => array(
					'type'  => 'text',
					'label' => __( 'Familiar 1 name', 'eleanor-vance' ),
				),
				'frame_1_role' => array(
					'type'  => 'text',
					'label' => __( 'Familiar 1 role', 'eleanor-vance' ),
				),
				'frame_1_text' => array(
					'type'  => 'textarea',
					'label' => __( 'Familiar 1 text', 'eleanor-vance' ),
				),
				'frame_1_alt'  => array(
					'type'  => 'text',
					'label' => __( 'Familiar 1 image description', 'eleanor-vance' ),
				),
				'frame_2'      => array(
					'type'    => 'image',
					'label'   => __( 'Familiar 2 GIF / image', 'eleanor-vance' ),
					'size'    => 'full',
					'heading' => __( 'Familiar 2', 'eleanor-vance' ),
				),
				'frame_2_name' => array(
					'type'  => 'text',
					'label' => __( 'Familiar 2 name', 'eleanor-vance' ),
				),
				'frame_2_role' => array(
					'type'  => 'text',
					'label' => __( 'Familiar 2 role', 'eleanor-vance' ),
				),
				'frame_2_text' => array(
					'type'  => 'textarea',
					'label' => __( 'Familiar 2 text', 'eleanor-vance' ),
				),
				'frame_2_alt'  => array(
					'type'  => 'text',
					'label' => __( 'Familiar 2 image description', 'eleanor-vance' ),
				),
				'frame_3'      => array(
					'type'    => 'image',
					'label'   => __( 'Familiar 3 GIF / image', 'eleanor-vance' ),
					'size'    => 'full',
					'heading' => __( 'Familiar 3', 'eleanor-vance' ),
				),
				'frame_3_name' => array(
					'type'  => 'text',
					'label' => __( 'Familiar 3 name', 'eleanor-vance' ),
				),
				'frame_3_role' => array(
					'type'  => 'text',
					'label' => __( 'Familiar 3 role', 'eleanor-vance' ),
				),
				'frame_3_text' => array(
					'type'  => 'textarea',
					'label' => __( 'Familiar 3 text', 'eleanor-vance' ),
				),
				'frame_3_alt'  => array(
					'type'  => 'text',
					'label' => __( 'Familiar 3 image description', 'eleanor-vance' ),
				),
				'anchor'       => $anchor,
			),
		),
		'banner'    => array(
			'label'   => __( 'Banner image', 'eleanor-vance' ),
			'icon'    => 'format-image',
			'desc'    => __( 'A full-width picture, shown whole and uncropped.', 'eleanor-vance' ),
			'summary' => 'image_alt',
			'fields'  => array(
				'image'     => array(
					'type'  => 'image',
					'label' => __( 'Image', 'eleanor-vance' ),
					'size'  => 'full',
				),
				'image_alt' => array(
					'type'  => 'text',
					'label' => __( 'Image description (for screen readers)', 'eleanor-vance' ),
				),
				'anchor'    => $anchor,
			),
		),
		'intro'     => array(
			'label'   => __( 'Heading and text', 'eleanor-vance' ),
			'icon'    => 'editor-aligncenter',
			'desc'    => __( 'Centred label, heading and short paragraph.', 'eleanor-vance' ),
			'summary' => 'title',
			'fields'  => array(
				'label'  => array(
					'type'  => 'text',
					'label' => __( 'Small label above the heading', 'eleanor-vance' ),
				),
				'title'  => array(
					'type'  => 'text',
					'label' => __( 'Heading', 'eleanor-vance' ),
				),
				'text'   => array(
					'type'  => 'textarea',
					'label' => __( 'Text', 'eleanor-vance' ),
				),
				'anchor' => $anchor,
			),
		),
		'feature'   => array(
			'label'   => __( 'Feature row', 'eleanor-vance' ),
			'icon'    => 'align-pull-right',
			'desc'    => __( 'Image beside a title, text and an optional button. Can open a book order dialog.', 'eleanor-vance' ),
			'summary' => 'title',
			'fields'  => array(
				'title'        => array(
					'type'  => 'text',
					'label' => __( 'Title', 'eleanor-vance' ),
				),
				'text'         => array(
					'type'  => 'textarea',
					'label' => __( 'Text (blank line starts a new paragraph)', 'eleanor-vance' ),
				),
				'look'         => array(
					'type'    => 'select',
					'label'   => __( 'Visual style', 'eleanor-vance' ),
					'options' => array(
						'classic' => __( 'Classic (drop cap)', 'eleanor-vance' ),
						'los'     => __( 'Two Lumps story row (gold italic)', 'eleanor-vance' ),
					),
				),
				'image'        => array(
					'type'    => 'image',
					'label'   => __( 'Image', 'eleanor-vance' ),
					'help'    => __( 'Portrait pictures (about 3:4) fit best. GIFs are supported.', 'eleanor-vance' ),
					'heading' => __( 'Image', 'eleanor-vance' ),
				),
				'image_alt'    => array(
					'type'  => 'text',
					'label' => __( 'Image description (for screen readers)', 'eleanor-vance' ),
				),
				'image_2'      => array(
					'type'  => 'image',
					'label' => __( 'Secondary image (optional companion beside the main image)', 'eleanor-vance' ),
				),
				'image_2_alt'  => array(
					'type'  => 'text',
					'label' => __( 'Secondary image description', 'eleanor-vance' ),
				),
				'image_side'   => array(
					'type'    => 'select',
					'label'   => __( 'Layout', 'eleanor-vance' ),
					'options' => $side,
				),
				'button_label' => array(
					'type'    => 'text',
					'label'   => __( 'Button text', 'eleanor-vance' ),
					'heading' => __( 'Button', 'eleanor-vance' ),
				),
				'book'         => array(
					'type'    => 'select',
					'label'   => __( 'Button opens the order dialog for', 'eleanor-vance' ),
					'options' => ev_book_choices(),
				),
				'button_url'   => array(
					'type'  => 'link',
					'label' => __( 'Custom button link (used when no book is chosen)', 'eleanor-vance' ),
				),
				'price'        => array(
					'type'  => 'text',
					'label' => __( 'Small text beside the button, e.g. a price (optional)', 'eleanor-vance' ),
				),
				'anchor'       => $anchor,
			),
		),
		'character' => array(
			'label'   => __( 'Character profile', 'eleanor-vance' ),
			'icon'    => 'id-alt',
			'desc'    => __( 'Portrait card beside a name, quote, biography and key details.', 'eleanor-vance' ),
			'summary' => 'name',
			'fields'  => array(
				'name'       => array(
					'type'  => 'text',
					'label' => __( 'Name', 'eleanor-vance' ),
				),
				'role'       => array(
					'type'  => 'text',
					'label' => __( 'Role / eyebrow (small gold line above the name)', 'eleanor-vance' ),
				),
				'quote'      => array(
					'type'  => 'textarea',
					'label' => __( 'Subtitle or quote (italic line under the name)', 'eleanor-vance' ),
				),
				'bio'        => array(
					'type'  => 'textarea',
					'label' => __( 'Biography', 'eleanor-vance' ),
				),
				'details'    => array(
					'type'  => 'textarea',
					'label' => __( 'Details (one per line, written as Label: Value)', 'eleanor-vance' ),
					'help'  => __( 'Example: Traits: Fearless • Independent • Determined', 'eleanor-vance' ),
				),
				'look'       => array(
					'type'    => 'select',
					'label'   => __( 'Visual style', 'eleanor-vance' ),
					'options' => array(
						'classic' => __( 'Classic plate', 'eleanor-vance' ),
						'los'     => __( 'Two Lumps cast row', 'eleanor-vance' ),
					),
				),
				'image'      => array(
					'type'    => 'image',
					'label'   => __( 'Portrait image', 'eleanor-vance' ),
					'help'    => __( 'Transparent PNG portraits fit best on the dark cast layout.', 'eleanor-vance' ),
					'heading' => __( 'Image', 'eleanor-vance' ),
				),
				'image_alt'  => array(
					'type'  => 'text',
					'label' => __( 'Image description (leave blank to use the name and role)', 'eleanor-vance' ),
				),
				'image_side' => array(
					'type'    => 'select',
					'label'   => __( 'Layout', 'eleanor-vance' ),
					'options' => $side,
				),
				'anchor'     => $anchor,
			),
		),
		'catalog'   => array(
			'label'   => __( 'Book catalogue', 'eleanor-vance' ),
			'icon'    => 'book-alt',
			'desc'    => __( 'The grid of book cards with excerpts and the order dialog.', 'eleanor-vance' ),
			'summary' => 'title',
			'fields'  => array(
				'label'  => array(
					'type'  => 'text',
					'label' => __( 'Small label above the heading', 'eleanor-vance' ),
				),
				'title'  => array(
					'type'  => 'text',
					'label' => __( 'Heading', 'eleanor-vance' ),
				),
				'anchor' => $anchor,
			),
		),
	);
}

/**
 * Field definitions for a type.
 *
 * @param string $type Section type.
 * @return array<string,array<string,mixed>>
 */
function ev_section_fields( $type ) {
	$types = ev_section_types();

	return isset( $types[ $type ] ) ? $types[ $type ]['fields'] : array();
}

/**
 * Starting content for each page. It mirrors the original design, so a fresh install
 * (or "Reset to defaults") shows exactly the same site.
 *
 * @param string $page Page key.
 * @return array<int,array<string,mixed>>
 */
/**
 * Home story rows matching the Two Lumps of Sugar reference (below the hero).
 *
 * @return array<int,array<string,mixed>>
 */
function ev_default_los_story_sections() {
	return array(
		array(
			'uid'          => 'wonder-waits',
			'type'         => 'feature',
			'enabled'      => 1,
			'anchor'       => 'wonder',
			'look'         => 'los',
			'title'        => __( 'Wonder waits. Danger follows.', 'eleanor-vance' ),
			'text'         => __( "Step into a kingdom where ancient secrets linger, unexpected friendships take root, and danger hides behind even the most enchanting doors. Join Barr'e and her companions on an adventure filled with curious creatures, tangled mysteries, and an evil that reaches farther than they know.\n\nIn Freedom, wonder and danger are never far apart—and nothing is quite what it seems.", 'eleanor-vance' ),
			'image'        => ev_theme_gif_token( 'squirrel_sass_clear' ),
			'image_alt'    => __( 'Bramble, an animated squirrel familiar with patterned fur', 'eleanor-vance' ),
			'image_2'      => '',
			'image_2_alt'  => '',
			'image_side'   => 'left',
			'button_label' => '',
			'book'         => '',
			'button_url'   => '',
			'price'        => '',
		),
		array(
			'uid'          => 'begin-adventure',
			'type'         => 'feature',
			'enabled'      => 1,
			'anchor'       => 'adventure',
			'look'         => 'los',
			'title'        => __( 'Two Lumps of Sugar: Expect the Unexpected', 'eleanor-vance' ),
			'text'         => __( "In the Kingdom of Freedom, a princess wants a way out. A quiet boy is being prepared for a future he knows nothing about. And an ancient enemy has been waiting centuries for the right moment.\n\nThirteen-year-old Barr’e has little patience for being told what to do. Fearless, independent, and fiercely rebellious, she longs to escape the restrictions of royal life.\n\nRaven’s life could hardly be more different. Adopted at birth and raised by Elroy, he is shy, thoughtful, and unaware that his upbringing has been quietly preparing him to become a leader. When destiny draws him and Barr’e together, powerful forces threaten to keep them apart.", 'eleanor-vance' ),
			'image'        => 'theme:images/book-two-lumps-hardcover.gif',
			'image_alt'    => __( 'Two Lumps of Sugar: Expect the Unexpected hardcover book', 'eleanor-vance' ),
			'image_2'      => ev_theme_gif_token( 'spider_ballet_clear' ),
			'image_2_alt'  => __( 'Silkwyn, an animated ballet spider hanging from golden silk', 'eleanor-vance' ),
			'image_side'   => 'right',
			'button_label' => __( 'Buy the Book', 'eleanor-vance' ),
			'book'         => 'whispering-oak',
			'button_url'   => '',
			'price'        => '',
		),
		array(
			'uid'          => 'meet-characters',
			'type'         => 'feature',
			'enabled'      => 1,
			'anchor'       => 'meet-characters',
			'look'         => 'los',
			'title'        => __( 'Meet the Characters', 'eleanor-vance' ),
			'text'         => __( "A rebellious princess. An unlikely hero. Companions with secrets of their own. Meet the unforgettable characters who bring the Kingdom of Freedom to life.", 'eleanor-vance' ),
			'image'        => 'theme:images/character-barre-home.png',
			'image_alt'    => __( "Barr'e, Princess of Freedom", 'eleanor-vance' ),
			'image_2'      => '',
			'image_2_alt'  => '',
			'image_side'   => 'left',
			'button_label' => __( 'Meet the Characters', 'eleanor-vance' ),
			'book'         => '',
			'button_url'   => '[characters]',
			'price'        => '',
		),
	);
}

function ev_default_sections( $page ) {
	$books = ev_get_chronicles_books();

	$feature = static function ( $uid, $anchor, $book_index ) use ( $books ) {
		$book = $books[ $book_index ];

		return array(
			'uid'          => $uid,
			'type'         => 'feature',
			'enabled'      => 1,
			'anchor'       => $anchor,
			'look'         => 'classic',
			'title'        => $book['title'],
			'text'         => $book['synopsis'],
			'image'        => $book['cover_token'],
			'image_alt'    => $book['title'],
			'image_2'      => '',
			'image_2_alt'  => '',
			'image_side'   => 'auto',
			'button_label' => __( 'Buy Now', 'eleanor-vance' ),
			'book'         => $book['id'],
			'button_url'   => '',
			'price'        => $book['price'],
		);
	};

	if ( 'characters' === $page ) {
		$cast     = ev_default_characters();
		$sections = array(
			array(
				'uid'       => 'banner',
				'type'      => 'banner',
				'enabled'   => 1,
				'anchor'    => '',
				'image'     => 'theme:images/characters-classroom.jpg',
				'image_alt' => __( "The company of Two Lumps of Sugar gathered in Freedom's classroom", 'eleanor-vance' ),
			),
			$cast[0],
			array(
				'uid'     => 'company-bridge',
				'type'    => 'intro',
				'enabled' => 1,
				'anchor'  => '',
				'label'   => '',
				'title'   => __( "Meet the rest of Freedom's unforgettable company", 'eleanor-vance' ),
				'text'    => '',
			),
		);
		foreach ( array_slice( $cast, 1 ) as $character ) {
			$sections[] = $character;
		}

		return $sections;
	}

	$home = array(
		array(
			'uid'        => 'hero',
			'type'       => 'hero',
			'enabled'    => 1,
			'anchor'     => 'home',
			'headline'   => __( 'Discover Two Lumps of Sugar and the Kingdom of Freedom', 'eleanor-vance' ),
			'highlight'  => '',
			'subtitle'   => __( 'Where you can Expect the Unexpected.', 'eleanor-vance' ),
			'btn1_label' => '',
			'btn1_url'   => '',
			'btn2_label' => '',
			'btn2_url'   => '',
			'bg_image'   => 'theme:images/hero-forest-bg.jpg',
			'bg_video'   => 'theme:video/hero-forest.mp4',
		),
	);

	return array_merge( $home, ev_default_los_story_sections() );
}

/**
 * Prefer a theme GIF asset, falling back through PNG/JPG names.
 *
 * @param string $slug Base file name without extension (e.g. squirrel_sass_clear).
 * @return string theme: token or empty string.
 */
function ev_theme_gif_token( $slug ) {
	$dir  = get_template_directory() . '/assets/images/';
	$base = ltrim( (string) $slug, '/' );

	foreach ( array( 'gif', 'png', 'jpg', 'jpeg', 'webp' ) as $ext ) {
		if ( file_exists( $dir . $base . '.' . $ext ) ) {
			return 'theme:images/' . $base . '.' . $ext;
		}
	}

	return '';
}

/**
 * Default familiar GIF showcase section.
 *
 * @return array<string,mixed>
 */
function ev_default_gif_section() {
	return array(
		'uid'          => 'familiars-gif',
		'type'         => 'gif',
		'enabled'      => 1,
		'anchor'       => 'familiars',
		'label'        => __( 'The Familiars', 'eleanor-vance' ),
		'title'        => __( 'Creatures that keep the forest company.', 'eleanor-vance' ),
		'text'         => __( 'Meet Bramble, Solwick and Silkwyn — the luminous companions who dart between the pages of Eldenmere.', 'eleanor-vance' ),
		'frame_1'      => ev_theme_gif_token( 'squirrel_sass_clear' ),
		'frame_1_name' => __( 'Bramble', 'eleanor-vance' ),
		'frame_1_role' => __( 'Canopy Familiar', 'eleanor-vance' ),
		'frame_1_text' => __( 'An ember-orange squirrel with tribal markings and a bushy patterned tail. Bramble keeps watch from the highest branches, leaving little trails of warmth wherever the story turns restless.', 'eleanor-vance' ),
		'frame_1_alt'  => __( 'Animated portrait of Bramble, an ember-orange squirrel with tribal markings.', 'eleanor-vance' ),
		'frame_2'      => ev_theme_gif_token( 'bee_boxer_clear' ),
		'frame_2_name' => __( 'Solwick', 'eleanor-vance' ),
		'frame_2_role' => __( 'Honey-Winged Hound', 'eleanor-vance' ),
		'frame_2_text' => __( 'A winged boxer-hound striped like a honeybee. Solwick hums through the clearing on gilded wings, equal parts loyal companion and sudden spark of mischief.', 'eleanor-vance' ),
		'frame_2_alt'  => __( 'Animated portrait of Solwick, a winged boxer-hound striped like a honeybee.', 'eleanor-vance' ),
		'frame_3'      => ev_theme_gif_token( 'spider_ballet_clear' ),
		'frame_3_name' => __( 'Silkwyn', 'eleanor-vance' ),
		'frame_3_role' => __( 'Silk Dancer', 'eleanor-vance' ),
		'frame_3_text' => __( 'A ballet spider in pink slippers, suspended from a golden thread. Silkwyn spins quiet courage into every scene, graceful even when the woods grow strange.', 'eleanor-vance' ),
		'frame_3_alt'  => __( 'Animated portrait of Silkwyn, a ballet spider hanging from golden silk.', 'eleanor-vance' ),
	);
}

/**
 * Two Lumps of Sugar cast for the Characters page.
 *
 * @return array<int,array<string,mixed>>
 */
function ev_default_characters() {
	$rows = array(
		array(
			'id'         => 'barre',
			'name'       => "Meet Barr'e",
			'role'       => 'THE WORLD OF TWO LUMPS OF SUGAR',
			'quote'      => 'The Rebellious Princess',
			'bio'        => "Being a princess does not make Barr'e obedient. Fearless, independent, and determined to make her own choices, the thirteen-year-old daughter of Freedom's rulers has little patience for anyone who tries to control her. With Scarlett beside her, she faces a world of strange doors and dangerous discoveries—where saving her friends may demand more courage than any royal title can provide.",
			'traits'     => 'Fearless • Independent • Determined',
			'image_side' => 'right',
			'file'       => 'character-barre.png',
		),
		array(
			'id'         => 'raven-voci',
			'name'       => 'Raven Voci',
			'role'       => 'THE UNLIKELY HERO',
			'quote'      => '',
			'bio'        => "Quiet by nature, Raven is more comfortable learning than drawing attention to himself. Raised by Elroy, he has been taught the wisdom of a leader and the skills of a warrior, without knowing what his future may hold. Thoughtful, athletic, and braver than his shy manner suggests, he brings a different kind of strength to Freedom's unfolding story.",
			'traits'     => 'Thoughtful • Quietly courageous • Conscientious',
			'image_side' => 'right',
			'file'       => 'character-raven-voci.png',
		),
		array(
			'id'         => 'elroy-voci',
			'name'       => 'Elroy Voci',
			'role'       => 'THE WATCHFUL GUARDIAN',
			'quote'      => '',
			'bio'        => "Advisor to Freedom's king and queen, leader among the Vreanile, and guardian to Raven, Elroy carries the weight of quiet vigilance. Tireless and exacting, he watches the roads of Freedom with a staff in hand and a promise he will not break.",
			'traits'     => "Tireless leader • Royal advisor • Raven's guardian",
			'image_side' => 'left',
			'file'       => 'character-elroy-voci.png',
		),
		array(
			'id'         => 'feadora',
			'name'       => 'Feadora Amazzy Bowler',
			'role'       => 'A FRIEND WITH FLAIR',
			'quote'      => '',
			'bio'        => "Feadora does not do anything quietly—not her opinions, not her costumes, and certainly not her friendships. As a creative designer with a formidable attitude, she is Barr'e's best friend and a fierce protector of the people she loves.",
			'traits'     => 'Creative • Outspoken • Fiercely protective',
			'image_side' => 'right',
			'file'       => 'character-feadora.png',
		),
		array(
			'id'         => 'libra-leidy',
			'name'       => 'Libra Leidy',
			'role'       => 'HIDDEN BETWEEN THE SHELVES',
			'quote'      => '',
			'bio'        => "Raised around the Library of Freedom, Libra knows the value of a good book—and is seldom shy about sharing what she knows. Brilliant, inquisitive, and occasionally a little too certain she has the answers, she brings a scholar's mind to Barr'e's adventures. But even someone at home among the shelves can discover that the world has questions no book makes easy.",
			'traits'     => 'Brilliant • Inquisitive • Ready for discovery',
			'image_side' => 'left',
			'file'       => 'character-libra-leidy.png',
		),
		array(
			'id'         => 'elysa-liddilhurry',
			'name'       => 'Ms Elysa Liddilhurry',
			'role'       => 'MORE THAN A SCHOOLTEACHER',
			'quote'      => '',
			'bio'        => 'With her made-up words and fondness for the children in her classroom, Ms Liddilhurry is not a teacher anyone forgets. Her unusual expressions can make her difficult to follow, but there is more behind them than her students might imagine. Warmth, heartache, and a past she does not easily reveal make her part of a much larger story.',
			'traits'     => 'Unconventional • Caring • Full of surprises',
			'image_side' => 'right',
			'file'       => 'character-elysa-liddilhurry.png',
		),
	);

	$sections = array();
	foreach ( $rows as $row ) {
		$sections[] = array(
			'uid'        => $row['id'],
			'type'       => 'character',
			'enabled'    => 1,
			'anchor'     => $row['id'],
			'look'       => 'los',
			'name'       => $row['name'],
			'role'       => $row['role'],
			'quote'      => $row['quote'],
			'bio'        => $row['bio'],
			'details'    => 'Traits: ' . $row['traits'],
			'image'      => 'theme:images/' . $row['file'],
			'image_alt'  => $row['name'] . ', ' . $row['role'],
			'image_side' => $row['image_side'],
		);
	}

	return $sections;
}

/**
 * Fill a stored section with every field its type defines.
 *
 * @param array<string,mixed> $section Raw section.
 * @return array<string,mixed>
 */
function ev_normalize_section( $section ) {
	$type  = isset( $section['type'] ) ? (string) $section['type'] : '';
	$blank = array(
		'uid'     => '',
		'type'    => $type,
		'enabled' => 1,
	);

	foreach ( ev_section_fields( $type ) as $key => $field ) {
		$blank[ $key ] = '';
		if ( in_array( $field['type'], array( 'image', 'video' ), true ) ) {
			$blank[ $key . '_id' ] = 0;
		}
	}

	return wp_parse_args( $section, $blank );
}

/**
 * Sections of a page, in display order.
 *
 * @param string $page         Page key.
 * @param bool   $visible_only Drop sections that are switched off.
 * @return array<int,array<string,mixed>>
 */
function ev_get_sections( $page, $visible_only = false ) {
	$pages = ev_section_pages();
	if ( ! isset( $pages[ $page ] ) ) {
		return array();
	}

	$saved    = get_option( $pages[ $page ]['option'], null );
	$sections = is_array( $saved ) ? $saved : ev_default_sections( $page );
	$types    = ev_section_types();
	$result   = array();

	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) || ! isset( $types[ $section['type'] ] ) ) {
			continue;
		}

		$section = ev_normalize_section( $section );
		if ( $visible_only && empty( $section['enabled'] ) ) {
			continue;
		}

		$result[] = $section;
	}

	return $result;
}

/**
 * Turn a stored image/video value into a URL.
 *
 * @param string $value Stored URL or `theme:` token.
 * @param int    $id    Media Library attachment ID, if any.
 * @param string $size  Image size; an empty string returns the file itself (video).
 * @return string
 */
function ev_media_url( $value, $id = 0, $size = 'large' ) {
	$id = absint( $id );
	if ( $id ) {
		$url = '' === $size ? wp_get_attachment_url( $id ) : wp_get_attachment_image_url( $id, $size );
		if ( $url ) {
			return $url;
		}
	}

	$value = (string) $value;
	if ( 0 === strpos( $value, 'theme:' ) ) {
		return get_template_directory_uri() . '/assets/' . ltrim( substr( $value, 6 ), '/' );
	}

	return $value;
}

/**
 * Local file behind a `theme:` token, or an empty string.
 *
 * @param string $value Stored value.
 * @return string
 */
function ev_theme_token_path( $value ) {
	$value = (string) $value;
	if ( 0 !== strpos( $value, 'theme:' ) ) {
		return '';
	}

	return get_template_directory() . '/assets/' . ltrim( substr( $value, 6 ), '/' );
}

/**
 * Image URL of a section field.
 *
 * @param array<string,mixed> $section Section.
 * @param string              $key     Field key.
 * @return string
 */
function ev_section_image( $section, $key ) {
	$fields = ev_section_fields( isset( $section['type'] ) ? $section['type'] : '' );
	$size   = isset( $fields[ $key ]['size'] ) ? $fields[ $key ]['size'] : 'large';

	return ev_media_url(
		isset( $section[ $key ] ) ? $section[ $key ] : '',
		isset( $section[ $key . '_id' ] ) ? $section[ $key . '_id' ] : 0,
		$size
	);
}

/**
 * Resolve a stored link: page tokens, #anchors, site-relative paths or full URLs.
 *
 * @param string $value Stored link.
 * @return string
 */
function ev_resolve_url( $value ) {
	$value = trim( (string) $value );
	$map   = array(
		'[home]'       => home_url( '/' ),
		'[about]'      => ev_about_url(),
		'[characters]' => ev_characters_url(),
		'[books]'      => ev_books_url(),
		'[contact]'    => ev_contact_url(),
	);

	if ( isset( $map[ $value ] ) ) {
		return $map[ $value ];
	}

	if ( '' !== $value && '/' === $value[0] && 0 !== strpos( $value, '//' ) ) {
		return home_url( $value );
	}

	return $value;
}

/**
 * Sanitise a link so only tokens, anchors, paths and web URLs are stored.
 *
 * @param string $value Raw link.
 * @return string
 */
function ev_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '/^\[(home|about|characters|books|contact)\]$/', $value ) ) {
		return $value;
	}

	if ( '#' === $value[0] ) {
		return '#' . preg_replace( '/[^A-Za-z0-9_\-]/', '', substr( $value, 1 ) );
	}

	if ( '/' === $value[0] && 0 !== strpos( $value, '//' ) ) {
		return '/' . ltrim( esc_url_raw( $value ), '/' );
	}

	return esc_url_raw( $value );
}

/**
 * Sanitise a stored image/video URL (or `theme:` token).
 *
 * @param string $value Raw value.
 * @return string
 */
function ev_sanitize_media_value( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '#^theme:[A-Za-z0-9_\-/\.]+$#', $value ) && false === strpos( $value, '..' ) ) {
		return $value;
	}

	return esc_url_raw( $value );
}

/**
 * Sanitise the sections submitted from the admin form.
 *
 * Running this twice on its own output returns the same data, which matters because
 * WordPress can call a setting's sanitise callback more than once.
 *
 * @param mixed  $input Raw submitted sections.
 * @param string $page  Page key.
 * @return array<int,array<string,mixed>>
 */
function ev_sanitize_sections( $input, $page ) {
	$pages = ev_section_pages();
	if ( ! is_array( $input ) || ! isset( $pages[ $page ] ) ) {
		return array();
	}

	$allowed = $pages[ $page ]['types'];
	$output  = array();
	$anchors = array();
	$uids    = array();

	foreach ( $input as $raw ) {
		if ( ! is_array( $raw ) || count( $output ) >= 60 ) {
			continue;
		}

		$type = isset( $raw['type'] ) ? sanitize_key( $raw['type'] ) : '';
		if ( ! in_array( $type, $allowed, true ) ) {
			continue;
		}

		$uid = isset( $raw['uid'] ) ? sanitize_key( $raw['uid'] ) : '';
		if ( '' === $uid || isset( $uids[ $uid ] ) ) {
			$uid = strtolower( wp_generate_password( 8, false, false ) );
		}
		$uids[ $uid ] = true;

		$section = array(
			'uid'     => $uid,
			'type'    => $type,
			'enabled' => empty( $raw['enabled'] ) ? 0 : 1,
		);

		foreach ( ev_section_fields( $type ) as $key => $field ) {
			$value = isset( $raw[ $key ] ) ? $raw[ $key ] : '';
			if ( is_array( $value ) ) {
				$value = '';
			}
			$value = (string) $value;

			switch ( $field['type'] ) {
				case 'textarea':
					$section[ $key ] = sanitize_textarea_field( $value );
					break;
				case 'link':
					$section[ $key ] = ev_sanitize_link( $value );
					break;
				case 'image':
				case 'video':
					$section[ $key ]         = ev_sanitize_media_value( $value );
					$section[ $key . '_id' ] = isset( $raw[ $key . '_id' ] ) ? absint( $raw[ $key . '_id' ] ) : 0;
					break;
				case 'select':
					$section[ $key ] = isset( $field['options'][ $value ] ) ? (string) $value : (string) key( $field['options'] );
					break;
				default:
					$section[ $key ] = sanitize_text_field( $value );
			}
		}

		if ( isset( $section['anchor'] ) ) {
			$anchor = sanitize_title( $section['anchor'] );
			if ( '' === $anchor ) {
				foreach ( array( 'headline', 'title', 'name' ) as $source ) {
					if ( ! empty( $section[ $source ] ) ) {
						$anchor = sanitize_title( $section[ $source ] );
						break;
					}
				}
			}
			if ( '' === $anchor ) {
				$anchor = 'section-' . $uid;
			}

			$base   = $anchor;
			$suffix = 2;
			while ( isset( $anchors[ $anchor ] ) ) {
				$anchor = $base . '-' . $suffix;
				++$suffix;
			}
			$anchors[ $anchor ] = true;
			$section['anchor']  = $anchor;
		}

		$output[] = $section;
	}

	return $output;
}

/**
 * Print the order dialog once per request, however many sections need it.
 */
function ev_render_book_modal() {
	static $printed = false;
	if ( $printed ) {
		return;
	}
	$printed = true;
	get_template_part( 'template-parts/book-modal' );
}

/**
 * Template part used to draw each section type.
 *
 * @return array<string,string>
 */
function ev_section_templates() {
	return array(
		'hero'      => 'template-parts/hero',
		'gif'       => 'template-parts/gif-showcase',
		'banner'    => 'template-parts/page-banner',
		'intro'     => 'template-parts/section-intro',
		'feature'   => 'template-parts/showcase-row',
		'character' => 'template-parts/character-row',
		'catalog'   => 'template-parts/book-catalog',
	);
}

/**
 * Ensure saved Home sections include the familiar GIF showcase after the hero.
 */
function ev_ensure_gif_section() {
	if ( get_option( 'ev_gif_section_seeded' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( ! is_array( $sections ) ) {
		update_option( 'ev_gif_section_seeded', 1, false );
		return;
	}

	foreach ( $sections as $section ) {
		if ( is_array( $section ) && isset( $section['type'] ) && 'gif' === $section['type'] ) {
			update_option( 'ev_gif_section_seeded', 1, false );
			return;
		}
	}

	$gif      = ev_default_gif_section();
	$updated  = array();
	$inserted = false;

	foreach ( $sections as $section ) {
		$updated[] = $section;
		if ( ! $inserted && is_array( $section ) && isset( $section['type'] ) && 'hero' === $section['type'] ) {
			$updated[]  = $gif;
			$inserted = true;
		}
	}

	if ( ! $inserted ) {
		array_unshift( $updated, $gif );
	}

	update_option( $option, $updated, false );
	update_option( 'ev_gif_section_seeded', 1, false );
}
add_action( 'init', 'ev_ensure_gif_section', 30 );

/**
 * Refresh saved familiar media to the new GIF assets and copy.
 */
function ev_refresh_gif_assets_v2() {
	if ( get_option( 'ev_gif_assets_v2' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	$defaults = ev_default_gif_section();

	if ( ! is_array( $sections ) ) {
		update_option( 'ev_gif_assets_v2', 1, false );
		return;
	}

	$changed = false;
	foreach ( $sections as $i => $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) || 'gif' !== $section['type'] ) {
			continue;
		}

		foreach ( array( 'frame_1', 'frame_2', 'frame_3' ) as $key ) {
			$sections[ $i ][ $key ] = $defaults[ $key ];
			foreach ( array( '_name', '_role', '_text', '_alt' ) as $suffix ) {
				$field = $key . $suffix;
				if ( '' === (string) ( isset( $section[ $field ] ) ? $section[ $field ] : '' ) && isset( $defaults[ $field ] ) ) {
					$sections[ $i ][ $field ] = $defaults[ $field ];
				}
			}
			// Always refresh role/text when upgrading from the old carousel.
			if ( empty( $section[ $key . '_role' ] ) ) {
				$sections[ $i ][ $key . '_role' ] = $defaults[ $key . '_role' ];
			}
			if ( empty( $section[ $key . '_text' ] ) ) {
				$sections[ $i ][ $key . '_text' ] = $defaults[ $key . '_text' ];
			}
		}

		$changed = true;
	}

	if ( $changed ) {
		update_option( $option, $sections, false );
	}

	update_option( 'ev_gif_assets_v2', 1, false );
}
add_action( 'init', 'ev_refresh_gif_assets_v2', 31 );

/**
 * Refresh Solwick to the white-background GIF asset.
 */
function ev_refresh_gif_assets_v3() {
	if ( get_option( 'ev_gif_assets_v3' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	$token    = ev_theme_gif_token( 'gif-solwick' );

	if ( ! is_array( $sections ) || '' === $token ) {
		update_option( 'ev_gif_assets_v3', 1, false );
		return;
	}

	$changed = false;
	foreach ( $sections as $i => $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) || 'gif' !== $section['type'] ) {
			continue;
		}
		$sections[ $i ]['frame_2']     = $token;
		$sections[ $i ]['frame_2_alt'] = __( 'Animated portrait of Solwick, a winged boxer-hound striped like a honeybee, on a white background.', 'eleanor-vance' );
		$changed                       = true;
	}

	if ( $changed ) {
		update_option( $option, $sections, false );
	}

	update_option( 'ev_gif_assets_v3', 1, false );
}
add_action( 'init', 'ev_refresh_gif_assets_v3', 32 );

/**
 * Point saved gif section media at transparent clear GIF assets.
 */
function ev_refresh_gif_assets_v4() {
	if ( get_option( 'ev_gif_assets_v4' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	$defaults = ev_default_gif_section();

	if ( ! is_array( $sections ) ) {
		update_option( 'ev_gif_assets_v4', 1, false );
		return;
	}

	$changed = false;
	foreach ( $sections as $i => $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) || 'gif' !== $section['type'] ) {
			continue;
		}
		$sections[ $i ]['frame_1'] = $defaults['frame_1'];
		$sections[ $i ]['frame_2'] = $defaults['frame_2'];
		$sections[ $i ]['frame_3'] = $defaults['frame_3'];
		$changed                   = true;
	}

	if ( $changed ) {
		update_option( $option, $sections, false );
	}

	update_option( 'ev_gif_assets_v4', 1, false );
}
add_action( 'init', 'ev_refresh_gif_assets_v4', 34 );

/**
 * Hide the Home familiars showcase; familiars now live on Contact.
 * Kept for sites that already ran it; superseded by ev_restore_home_familiars_v1.
 */
function ev_disable_home_gif_showcase() {
	if ( get_option( 'ev_home_gif_disabled_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );

	if ( ! is_array( $sections ) ) {
		update_option( 'ev_home_gif_disabled_v1', 1, false );
		return;
	}

	$changed = false;
	foreach ( $sections as $i => $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) || 'gif' !== $section['type'] ) {
			continue;
		}
		$sections[ $i ]['enabled'] = 0;
		$changed                   = true;
	}

	if ( $changed ) {
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_gif_disabled_v1', 1, false );
}
add_action( 'init', 'ev_disable_home_gif_showcase', 33 );

/**
 * Restore Home familiars (clear GIFs) and remove the Chronicles catalog block.
 */
function ev_restore_home_familiars_v1() {
	if ( get_option( 'ev_home_familiars_restored_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	$defaults = ev_default_gif_section();

	if ( ! is_array( $sections ) ) {
		update_option( 'ev_home_familiars_restored_v1', 1, false );
		return;
	}

	$updated      = array();
	$has_gif      = false;
	$hero_index   = null;

	foreach ( $sections as $i => $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) ) {
			continue;
		}

		// Drop the homepage book catalog ("Three volumes. One living realm.").
		if ( 'catalog' === $section['type'] ) {
			continue;
		}

		if ( 'hero' === $section['type'] ) {
			$hero_index = count( $updated );
			if ( isset( $section['btn1_url'] ) && '#the-chronicles' === $section['btn1_url'] ) {
				$section['btn1_url']   = '#familiars';
				$section['btn1_label'] = __( 'Meet The Familiars', 'eleanor-vance' );
			}
		}

		if ( 'gif' === $section['type'] ) {
			$has_gif                 = true;
			$section['enabled']      = 1;
			$section['anchor']       = $defaults['anchor'];
			$section['label']        = $defaults['label'];
			$section['title']        = $defaults['title'];
			$section['text']         = $defaults['text'];
			$section['frame_1']      = $defaults['frame_1'];
			$section['frame_1_name'] = $defaults['frame_1_name'];
			$section['frame_1_role'] = $defaults['frame_1_role'];
			$section['frame_1_text'] = $defaults['frame_1_text'];
			$section['frame_1_alt']  = $defaults['frame_1_alt'];
			$section['frame_2']      = $defaults['frame_2'];
			$section['frame_2_name'] = $defaults['frame_2_name'];
			$section['frame_2_role'] = $defaults['frame_2_role'];
			$section['frame_2_text'] = $defaults['frame_2_text'];
			$section['frame_2_alt']  = $defaults['frame_2_alt'];
			$section['frame_3']      = $defaults['frame_3'];
			$section['frame_3_name'] = $defaults['frame_3_name'];
			$section['frame_3_role'] = $defaults['frame_3_role'];
			$section['frame_3_text'] = $defaults['frame_3_text'];
			$section['frame_3_alt']  = $defaults['frame_3_alt'];
		}

		$updated[] = $section;
	}

	if ( ! $has_gif ) {
		$insert_at = null === $hero_index ? 0 : $hero_index + 1;
		array_splice( $updated, $insert_at, 0, array( $defaults ) );
	}

	update_option( $option, $updated, false );
	update_option( 'ev_home_familiars_restored_v1', 1, false );
}
add_action( 'init', 'ev_restore_home_familiars_v1', 35 );

/**
 * Keep only The Whispering Oak feature on Home; drop Books II & III rows.
 */
function ev_trim_home_book_features_v1() {
	if ( get_option( 'ev_trim_home_book_features_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	$remove   = array( 'bells-of-silvermere', 'starlit-conservatory' );

	if ( ! is_array( $sections ) ) {
		update_option( 'ev_trim_home_book_features_v1', 1, false );
		return;
	}

	$updated = array();
	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) ) {
			continue;
		}
		if ( 'feature' === $section['type'] && ! empty( $section['book'] ) && in_array( $section['book'], $remove, true ) ) {
			continue;
		}
		$updated[] = $section;
	}

	update_option( $option, $updated, false );
	update_option( 'ev_trim_home_book_features_v1', 1, false );
}
add_action( 'init', 'ev_trim_home_book_features_v1', 36 );

/**
 * Replace Home familiars carousel + book feature with LOS story rows.
 */
function ev_home_los_story_rows_v1() {
	if ( get_option( 'ev_home_los_story_rows_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );

	if ( ! is_array( $sections ) ) {
		update_option( 'ev_home_los_story_rows_v1', 1, false );
		return;
	}

	$kept = array();
	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) ) {
			continue;
		}
		$type = $section['type'];
		$uid  = isset( $section['uid'] ) ? $section['uid'] : '';
		if ( 'gif' === $type || 'catalog' === $type ) {
			continue;
		}
		if ( 'feature' === $type && ( 0 === strpos( (string) $uid, 'row-' ) || ! empty( $section['book'] ) ) ) {
			continue;
		}
		if ( in_array( $uid, array( 'wonder-waits', 'begin-adventure', 'meet-characters' ), true ) ) {
			continue;
		}
		$kept[] = $section;
	}

	$hero_index = null;
	foreach ( $kept as $i => $section ) {
		if ( isset( $section['type'] ) && 'hero' === $section['type'] ) {
			$hero_index = $i;
			break;
		}
	}

	$insert_at = null === $hero_index ? 0 : $hero_index + 1;
	array_splice( $kept, $insert_at, 0, ev_default_los_story_sections() );

	update_option( $option, $kept, false );
	update_option( 'ev_home_los_story_rows_v1', 1, false );
}
add_action( 'init', 'ev_home_los_story_rows_v1', 37 );

/**
 * Replace Characters page cast with Two Lumps of Sugar profiles.
 */
function ev_characters_los_cast_v1() {
	if ( get_option( 'ev_characters_los_cast_v1' ) ) {
		return;
	}

	update_option( 'ev_sections_characters', ev_default_sections( 'characters' ), false );
	update_option( 'ev_characters_los_cast_v1', 1, false );
}
add_action( 'init', 'ev_characters_los_cast_v1', 38 );

/**
 * Point Home “Meet the Characters” teaser at the transparent Barr'e PNG.
 */
function ev_home_barre_png_v1() {
	if ( get_option( 'ev_home_barre_png_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'meet-characters' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/character-barre.png';
			$section['image_alt'] = __( "Barr'e, Princess of Freedom", 'eleanor-vance' );
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_barre_png_v1', 1, false );
}
add_action( 'init', 'ev_home_barre_png_v1', 39 );

/**
 * Refresh Home hero copy to the Two Lumps of Sugar lockup.
 */
function ev_home_los_hero_copy_v1() {
	if ( get_option( 'ev_home_los_hero_copy_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['type'] ) || 'hero' !== $section['type'] ) {
				continue;
			}
			$section['headline']   = __( 'Discover Two Lumps of Sugar and the Kingdom of Freedom', 'eleanor-vance' );
			$section['highlight']  = '';
			$section['subtitle']   = __( 'Where you can Expect the Unexpected.', 'eleanor-vance' );
			$section['btn1_label'] = '';
			$section['btn1_url']   = '';
			$section['btn2_label'] = '';
			$section['btn2_url']   = '';
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_los_hero_copy_v1', 1, false );
}
add_action( 'init', 'ev_home_los_hero_copy_v1', 40 );

/**
 * Refresh cast portraits to the new vignette character arts (Characters + Home teaser).
 */
function ev_los_character_arts_v2() {
	if ( get_option( 'ev_los_character_arts_v2' ) ) {
		return;
	}

	$cast_files = array(
		'barre'             => 'character-barre.png',
		'raven-voci'        => 'character-raven-voci.png',
		'elroy-voci'        => 'character-elroy-voci.png',
		'feadora'           => 'character-feadora.png',
		'libra-leidy'       => 'character-libra-leidy.png',
		'elysa-liddilhurry' => 'character-elysa-liddilhurry.png',
	);

	$characters = get_option( 'ev_sections_characters', null );
	if ( is_array( $characters ) ) {
		foreach ( $characters as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || empty( $cast_files[ $section['uid'] ] ) ) {
				continue;
			}
			$section['image']    = 'theme:images/' . $cast_files[ $section['uid'] ];
			$section['image_id'] = 0;
			$section['look']     = 'los';
		}
		unset( $section );
		update_option( 'ev_sections_characters', $characters, false );
	}

	$home = get_option( 'ev_sections_home', null );
	if ( is_array( $home ) ) {
		foreach ( $home as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'meet-characters' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/character-barre.png';
			$section['image_id']  = 0;
			$section['image_alt'] = __( "Barr'e, Princess of Freedom", 'eleanor-vance' );
		}
		unset( $section );
		update_option( 'ev_sections_home', $home, false );
	}

	update_option( 'ev_los_character_arts_v2', 1, false );
}
add_action( 'init', 'ev_los_character_arts_v2', 41 );

/**
 * Restore / refresh the Characters page classroom banner (cropped strip).
 */
function ev_characters_classroom_banner_v1() {
	if ( get_option( 'ev_characters_classroom_banner_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_characters';
	$sections = get_option( $option, null );
	$banner   = array(
		'uid'       => 'banner',
		'type'      => 'banner',
		'enabled'   => 1,
		'anchor'    => '',
		'image'     => 'theme:images/characters-classroom.jpg',
		'image_alt' => __( "The company of Two Lumps of Sugar gathered in Freedom's classroom", 'eleanor-vance' ),
		'image_id'  => 0,
	);

	if ( ! is_array( $sections ) || ! $sections ) {
		update_option( $option, ev_default_sections( 'characters' ), false );
		update_option( 'ev_characters_classroom_banner_v1', 1, false );
		return;
	}

	$found = false;
	foreach ( $sections as &$section ) {
		if ( ! is_array( $section ) || empty( $section['type'] ) || 'banner' !== $section['type'] ) {
			continue;
		}
		$section['uid']       = 'banner';
		$section['enabled']   = 1;
		$section['image']     = $banner['image'];
		$section['image_alt'] = $banner['image_alt'];
		$section['image_id']  = 0;
		$found                = true;
		break;
	}
	unset( $section );

	if ( ! $found ) {
		array_unshift( $sections, $banner );
	} else {
		// Ensure banner is first so cast copy stays visible below the strip.
		$reordered = array();
		$banner_sec = null;
		foreach ( $sections as $section ) {
			if ( is_array( $section ) && isset( $section['type'] ) && 'banner' === $section['type'] && null === $banner_sec ) {
				$banner_sec = $section;
				continue;
			}
			$reordered[] = $section;
		}
		if ( $banner_sec ) {
			array_unshift( $reordered, $banner_sec );
			$sections = $reordered;
		}
	}

	update_option( $option, $sections, false );
	update_option( 'ev_characters_classroom_banner_v1', 1, false );
}
add_action( 'init', 'ev_characters_classroom_banner_v1', 42 );

/**
 * Point Begin the Adventure / shop hardcover at the dark cover mockup JPG.
 */
function ev_los_hardcover_jpg_v1() {
	if ( get_option( 'ev_los_hardcover_jpg_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']    = 'theme:images/book-two-lumps-hardcover.jpg';
			$section['image_id'] = 0;
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_los_hardcover_jpg_v1', 1, false );
}
add_action( 'init', 'ev_los_hardcover_jpg_v1', 43 );

/**
 * Swap Begin the Adventure / shop hardcover to the animated GIF mockup.
 */
function ev_los_hardcover_gif_v1() {
	if ( get_option( 'ev_los_hardcover_gif_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']    = 'theme:images/book-two-lumps-hardcover.gif';
			$section['image_id'] = 0;
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_los_hardcover_gif_v1', 1, false );
}
add_action( 'init', 'ev_los_hardcover_gif_v1', 44 );

/**
 * Refresh Home Begin the Adventure copy to Book One sales title + synopsis teaser.
 */
function ev_home_begin_adventure_copy_v2() {
	if ( get_option( 'ev_home_begin_adventure_copy_v2' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['title'] = __( 'Two Lumps of Sugar: Expect the Unexpected', 'eleanor-vance' );
			$section['text']  = __( "In the Kingdom of Freedom, a princess wants a way out. A quiet boy is being prepared for a future he knows nothing about. And an ancient enemy has been waiting centuries for the right moment.\n\nThirteen-year-old Barr’e has little patience for being told what to do. Fearless, independent, and fiercely rebellious, she longs to escape the restrictions of royal life.\n\nRaven’s life could hardly be more different. Adopted at birth and raised by Elroy, he is shy, thoughtful, and unaware that his upbringing has been quietly preparing him to become a leader. When destiny draws him and Barr’e together, powerful forces threaten to keep them apart.", 'eleanor-vance' );
			$section['image']     = 'theme:images/book-two-lumps-hardcover.gif';
			$section['image_alt'] = __( 'Two Lumps of Sugar hardcover book mockup', 'eleanor-vance' );
			$section['image_id']  = 0;
			$section['book']      = 'whispering-oak';
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_begin_adventure_copy_v2', 1, false );
}
add_action( 'init', 'ev_home_begin_adventure_copy_v2', 45 );

/**
 * Swap Begin the Adventure book art to the coloring companion mockup.
 */
function ev_los_coloring_mockup_v1() {
	if ( get_option( 'ev_los_coloring_mockup_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/book-two-lumps-coloring.gif';
			$section['image_alt'] = __( 'Two Lumps of Sugar coloring companion book mockup', 'eleanor-vance' );
			$section['image_id']  = 0;
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_los_coloring_mockup_v1', 1, false );
}
add_action( 'init', 'ev_los_coloring_mockup_v1', 46 );

/**
 * Upgrade coloring companion art to the animated transparent GIF.
 */
function ev_los_coloring_gif_v1() {
	if ( get_option( 'ev_los_coloring_gif_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/book-two-lumps-coloring.gif';
			$section['image_alt'] = __( 'Two Lumps of Sugar coloring companion book mockup', 'eleanor-vance' );
			$section['image_id']  = 0;
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_los_coloring_gif_v1', 1, false );
}
add_action( 'init', 'ev_los_coloring_gif_v1', 47 );

/**
 * Restore coloring companion GIF after a hardcover swap.
 */
function ev_los_coloring_gif_restore_v1() {
	if ( get_option( 'ev_los_coloring_gif_restore_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/book-two-lumps-coloring.gif';
			$section['image_alt'] = __( 'Two Lumps of Sugar coloring companion book mockup', 'eleanor-vance' );
			$section['image_id']  = 0;
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	delete_option( 'ev_los_hardcover_clear_gif_v2' );
	update_option( 'ev_los_coloring_gif_restore_v1', 1, false );
}
add_action( 'init', 'ev_los_coloring_gif_restore_v1', 49 );

/**
 * Update Home "Meet the Characters" section to use the new Barr'e image.
 */
function ev_home_barre_home_png_v1() {
	if ( get_option( 'ev_home_barre_home_png_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'meet-characters' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/character-barre-home.png';
			$section['image_id']  = 0;
			$section['image_alt'] = __( "Barr'e, Princess of Freedom", 'eleanor-vance' );
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_barre_home_png_v1', 1, false );
}
add_action( 'init', 'ev_home_barre_home_png_v1', 50 );

/**
 * Update Home "begin-adventure" section to display the static hardcover book image.
 */
function ev_home_book_cover_jpg_v1() {
	if ( get_option( 'ev_home_book_cover_jpg_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/book-two-lumps-home.jpg';
			$section['image_id']  = 0;
			$section['image_alt'] = __( 'Two Lumps of Sugar: Expect the Unexpected hardcover book', 'eleanor-vance' );
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_book_cover_jpg_v1', 1, false );
}
add_action( 'init', 'ev_home_book_cover_jpg_v1', 51 );

/**
 * Update Home "begin-adventure" section to use the transparent PNG book cover.
 */
function ev_home_book_cover_png_v1() {
	if ( get_option( 'ev_home_book_cover_png_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/book-two-lumps-home.png';
			$section['image_id']  = 0;
			$section['image_alt'] = __( 'Two Lumps of Sugar: Expect the Unexpected hardcover book', 'eleanor-vance' );
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_book_cover_png_v1', 1, false );
}
add_action( 'init', 'ev_home_book_cover_png_v1', 52 );

/**
 * Update Home "begin-adventure" section to use the animated hardcover book GIF.
 */
function ev_home_book_hardcover_gif_v1() {
	if ( get_option( 'ev_home_book_hardcover_gif_v1' ) ) {
		return;
	}

	$option   = 'ev_sections_home';
	$sections = get_option( $option, null );
	if ( is_array( $sections ) ) {
		foreach ( $sections as &$section ) {
			if ( ! is_array( $section ) || empty( $section['uid'] ) || 'begin-adventure' !== $section['uid'] ) {
				continue;
			}
			$section['image']     = 'theme:images/book-two-lumps-hardcover.gif';
			$section['image_id']  = 0;
			$section['image_alt'] = __( 'Two Lumps of Sugar: Expect the Unexpected animated hardcover book', 'eleanor-vance' );
		}
		unset( $section );
		update_option( $option, $sections, false );
	}

	update_option( 'ev_home_book_hardcover_gif_v1', 1, false );
}
add_action( 'init', 'ev_home_book_hardcover_gif_v1', 53 );

/**
 * Contact-page familiar messengers (black-stage GIFs with purposeful copy).
 *
 * @return array<int,array<string,string>>
 */
function ev_contact_familiars() {
	return array(
		array(
			'name' => __( 'Bramble', 'eleanor-vance' ),
			'role' => __( 'Keeps watch while you write', 'eleanor-vance' ),
			'text' => __( 'Begin your letter below — Bramble stays with the page until it is ready to leave.', 'eleanor-vance' ),
			'alt'  => __( 'Bramble, the canopy familiar, animated on a black stage.', 'eleanor-vance' ),
			'file' => 'squirrel_sass_clear',
		),
		array(
			'name' => __( 'Solwick', 'eleanor-vance' ),
			'role' => __( 'Carries your letter through the clearing', 'eleanor-vance' ),
			'text' => __( 'When you press Send, Solwick takes the sealed note toward the Highland Studio.', 'eleanor-vance' ),
			'alt'  => __( 'Solwick, the honey-winged hound, animated on a black stage.', 'eleanor-vance' ),
			'file' => 'bee_boxer_clear',
		),
		array(
			'name' => __( 'Silkwyn', 'eleanor-vance' ),
			'role' => __( 'Spins a reply from the studio', 'eleanor-vance' ),
			'text' => __( 'While you wait, wander the Shop — Silkwyn is already weaving the next answer.', 'eleanor-vance' ),
			'alt'  => __( 'Silkwyn, the silk dancer, animated on a black stage.', 'eleanor-vance' ),
			'file' => 'spider_ballet_clear',
		),
	);
}

/**
 * Draw every visible section of a page.
 *
 * @param string $page Page key.
 */
function ev_render_sections( $page ) {
	$templates  = ev_section_templates();
	$row        = 0;
	$h1_taken   = false;
	$needs_book = false;

	foreach ( ev_get_sections( $page, true ) as $section ) {
		$type = $section['type'];
		$args = array(
			'section' => $section,
			'row'     => $row,
			'h1'      => ! $h1_taken,
		);

		if ( in_array( $type, array( 'hero', 'intro', 'catalog' ), true ) ) {
			$h1_taken = true;
		}

		if ( 'catalog' === $type || ( 'feature' === $type && ! empty( $section['book'] ) ) ) {
			$needs_book = true;
		}

		get_template_part( $templates[ $type ], null, $args );

		if ( in_array( $type, array( 'feature', 'character' ), true ) ) {
			++$row;
		}
	}

	if ( $needs_book ) {
		ev_render_book_modal();
	}
}

/**
 * Whether the image sits on the left for a row-style section.
 *
 * @param array<string,mixed> $section Section.
 * @param int                 $row     Position among the row-style sections (0-based).
 * @return bool
 */
function ev_section_image_left( $section, $row ) {
	if ( isset( $section['image_side'] ) && 'left' === $section['image_side'] ) {
		return true;
	}

	if ( isset( $section['image_side'] ) && 'right' === $section['image_side'] ) {
		return false;
	}

	return 1 === ( (int) $row % 2 );
}

/**
 * Attribute for the section element: its anchor ID.
 *
 * @param array<string,mixed> $section Section.
 * @return string
 */
function ev_section_id_attr( $section ) {
	return ! empty( $section['anchor'] ) ? ' id="' . esc_attr( $section['anchor'] ) . '"' : '';
}

/**
 * Details list for a character: "Label: Value" lines with a matching icon.
 *
 * @param string $text Raw textarea value.
 * @return array<int,array{label:string,value:string,icon:string}>
 */
function ev_parse_details( $text ) {
	$facts = array();
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}

		$label = '';
		$value = $line;
		$pos   = strpos( $line, ':' );
		if ( false !== $pos ) {
			$label = trim( substr( $line, 0, $pos ) );
			$value = trim( substr( $line, $pos + 1 ) );
		}

		$haystack = strtolower( $label );
		$icon     = 'star';
		if ( preg_match( '/home|origin|place|realm|location/', $haystack ) ) {
			$icon = 'location_on';
		} elseif ( preg_match( '/relic|item|tool|weapon|key/', $haystack ) ) {
			$icon = 'key';
		} elseif ( preg_match( '/appear|book|debut|story|first/', $haystack ) ) {
			$icon = 'auto_stories';
		}

		$facts[] = array(
			'label' => $label,
			'value' => $value,
			'icon'  => $icon,
		);
	}

	return $facts;
}
