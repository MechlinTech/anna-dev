<?php
/**
 * Homepage content data.
 *
 * Change copy, book titles, characters, and image files here.
 * Templates under template-parts/home/ only render this data.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full homepage payload.
 *
 * @return array<string,mixed>
 */
function ev_home_content() {
	static $content = null;

	if ( null !== $content ) {
		return $content;
	}

	$content = array(
		'hero'       => ev_home_hero(),
		'welcome'    => ev_home_welcome(),
		'books'      => ev_home_books(),
		'realm'      => ev_home_realm(),
		'characters' => ev_home_characters(),
		'about'      => ev_home_about(),
		'letters'    => ev_home_letters(),
		'quote'      => ev_home_quote(),
	);

	return $content;
}

/**
 * Hero section data.
 *
 * @return array<string,mixed>
 */
function ev_home_hero() {
	return array(
		'eyebrow'       => 'The Elderwood Chronicles',
		'title'         => 'Where forests remember',
		'title_accent'  => 'every secret.',
		'text'          => 'A trilogy of folklore, whispered woodland secrets, and quiet magic — written for readers who still believe the rustle of an enchanted leaf.',
		'primary_cta'   => array(
			'label' => 'Begin the journey',
			'url'   => '#books-showcase',
		),
		'secondary_cta' => array(
			'label' => 'Read the prologue',
			'url'   => '#welcome-story',
		),
		'featured_books' => array(
			array(
				'id'    => 'left',
				'title' => 'Bells of Silvermere',
				'image' => ev_img(
					'hero-book-2.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuDCmehEi_ETNsOtat_u4vnLkllYDy3BjbJh4eT5PNdgm_zS38XIcRWWRDKEIDNzMx6ekIUsi0OWY_1uEmXdU-zGRqSHbR6En_zN_2HHSzICgMoaWcUKLS6Hh-ME6gAhMjbf-ge5opdm2tieixI7EiTlbQls2aWvnSx53KBu4B7aQjrkvHAOyDeVtrCNrvx60eICkNRA8c9-tJw6e-nvrQ--L6AgK6lRsL07WeWRXo6W'
				),
				'alt'   => 'Cover art for Bells of Silvermere.',
			),
			array(
				'id'    => 'center',
				'title' => 'The Starlit Conservatory',
				'image' => ev_img(
					'hero-book-3.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuCPSDnrQsTTwRJN121R04csE-W5EygpltijQdV3QQ_II6xAmODL2SyGI5UqBS2sV0d6FWSjCJ1J7iBRTqCrDWZwOI-Ilthts7yNeD5n10IUrntuBUijJcCkBB3V_Fvbm-hG0bcSk76sIuCQB25yDRcxleGvsdyZbcGejltcGhR7yfRHAAvFxfWfgxmm4m3vBWqxsHtfu2az6pVDyTS5nO03d57FKlyXhDwT1Ttpqu15'
				),
				'alt'   => 'Cover art for The Starlit Conservatory.',
			),
			array(
				'id'    => 'right',
				'title' => 'The Whispering Oak',
				'image' => ev_img(
					'hero-book-1.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuDnj_s2GFMPE38zrwYA5ece9BCeUVy8-onjtA39UEAAQpxGA7Xj4vViFNQl7IpAvLqsfiWaKjvg4sZ-oFrH4VugHi-XXphCHEOTZbcG4m7wrdVeSQCBNb3pE4JWeJ2HV1mI6U5beDqqV4zQH_IO1UTZ9BxzR3Nidzx9WRbSFaXVizoB0-lhfFZ7-GHS_x-I_mdKtQFvLwK75whVatSGdZHUy2ChoNRvt-Z5pXqWJiON'
				),
				'alt'   => 'Cover art for The Whispering Oak.',
			),
		),
	);
}

/**
 * Welcome / prologue section.
 *
 * @return array<string,mixed>
 */
function ev_home_welcome() {
	return array(
		'id'      => 'welcome-story',
		'title'   => 'A doorway between maps and myth',
		'text'    => 'Cross the last inked road and the realm begins. Ancient folklore, lantern-lit clearings, and quiet, enduring magic wait on the other side of the page — for readers who still listen when the leaves speak.',
		'quote'   => 'I still believe the rustle of an enchanted leaf is a kind of map, if you are patient enough to read it.',
		'cta'     => array(
			'label' => 'Enter the realm',
			'url'   => '#the-realm',
		),
		'stats'   => array(
			array(
				'value' => '3',
				'label' => 'Volumes',
			),
			array(
				'value' => '12',
				'label' => 'Years in the telling',
			),
			array(
				'value' => '4',
				'label' => 'Hearts of the realm',
			),
		),
		'image'   => ev_img(
			'welcome-book.jpg',
			'https://lh3.googleusercontent.com/aida-public/AB6AXuDYonEzrjirupCVriuVSTvwl9mzX4P3tEs3JvzSa4tEJeDHvfUBLw5qP94umXpq7OhqrSWEzG2IrUrlvjggmddovKrCG02CGY27zc50lAExrl8dFbBTLWWlisUqkE6AfRBvQSiIr-ACl73AxpvTrMENVTBB1CaAAMVCTELROZAgSH_6_fA1LhqmgRbFrQMy2LLNqXSLCno7ewx3neFuGCGeyqn0HuiczCyiH0FlPZV2'
		),
		'alt'     => 'An open antique book resting on a mossy stone table in a sunlit forest clearing.',
		'caption' => 'The first page, still warm from the hearth.',
	);
}

/**
 * Book series cards and dialogs.
 *
 * @return array<string,mixed>
 */
function ev_home_books() {
	return array(
		'id'    => 'books-showcase',
		'title' => 'Three volumes. One living realm.',
		'items' => array(
			array(
				'id'       => 'book-1',
				'volume'   => 'Book I',
				'title'    => 'The Whispering Oak',
				'subtitle' => 'The Cartographer’s Key',
				'excerpt'  => 'When a forgotten key surfaces beneath the roots of the Whispering Oak, a reluctant cartographer must cross into a realm where memories are traded like gold.',
				'dialog'   => 'A reluctant cartographer follows a forgotten key into a woodland where memories are currency and every path remembers who walked it last.',
				'image'    => ev_img(
					'series-book-1.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuAN_Ob6YiUAAryCxwuJtE0Hz37gvpM542BYTAKvVxQH9D3tff3_1muFZ5w1bHbxD3f4kg6OE4OOLQS8vVsMOcGWffTpP9P5wRiAkA3XsbUp70SoQPHn9ga0Vcx13_zA_ZDu8zVI-5mC21YlQwE_5Ejy4vDY8IhU_T14c2r0b9QaSI61xI6jWe9PhHWJ9N5so-RlB7L4tGBHKZ8h_FX-Z_XbVl7Lbv6wNT4c4PTWaM-_'
				),
				'alt'      => 'Book cover for The Whispering Oak.',
			),
			array(
				'id'       => 'book-2',
				'volume'   => 'Book II',
				'title'    => 'Bells of Silvermere',
				'subtitle' => 'A Sunken Pact',
				'excerpt'  => 'Across the Silvermere, ancient bells begin to chime beneath the water, awakening a pact made centuries ago between the woodland spirits and the crown.',
				'dialog'   => 'Sunken bells awaken an ancient pact, drawing woodland spirits and the crown alike into a story that begins beneath the waterline.',
				'image'    => ev_img(
					'series-book-2.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuC20WXkHUqOtfhwSlGJkW9A1Uctg5uq_4-21pIOS8ZowqygvGBwkBdXiDV62r2YJnVdGiDFkzNfw7ATVtq7CFzrKRf3k4imPCCZduOMBCbiichL39wj-hQbprdnv4Dwdgv01tYkGuGH--7UXV7K8ezBntQkF_PIOWhOdNido8c9svUlOxhsvbqLuXxIracbkfTRD-w6wGWNbFCRVCAVP2iJo6UrcRlXlfwdlPc3qHs0'
				),
				'alt'      => 'Book cover for Bells of Silvermere.',
			),
			array(
				'id'       => 'book-3',
				'volume'   => 'Book III',
				'title'    => 'The Starlit Conservatory',
				'subtitle' => 'The Last Prophecy',
				'excerpt'  => 'As winter settles over the Starlit Conservatory, the final threads of the prophecy converge, demanding a choice that will reshape the magic of the realm forever.',
				'dialog'   => 'Winter settles over the conservatory as prophecy threads converge, asking one final choice that will reshape the realm’s magic.',
				'image'    => ev_img(
					'series-book-3.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuBH4hlUI5iB8pE7fTJXBfm0-6MtQc_4cdS-5kC-UtDJ6qVtU-vBUmDwY0FJ1YMwhG98k7Q_8EU7NpineLc7SeVyPZmpFg_6OEVtl86WdZ2PF4qpn9iIOde_h531dg4hba6BOiUkfT7QRBp1Zsm7Wcd8_GGQzHg6uoDntHydLEVUQyg8eEm3_F7PEhyEHiIMtwXkcuso3OMeJb-jP3XNU7M8WL1_eJTjNJd_z_lK2Xbt'
				),
				'alt'      => 'Book cover for The Starlit Conservatory.',
			),
		),
	);
}

/**
 * Realm places.
 *
 * @return array<string,mixed>
 */
function ev_home_realm() {
	return array(
		'id'    => 'the-realm',
		'title' => 'Elderwood, Silvermere, and the paths between.',
		'text'   => 'Three corners of a living realm, each with its own weather and its own memory. Every path remembers who walked it last.',
		'video'  => ev_video( 'realm-forest.mp4' ),
		'poster' => ev_img( 'hero-forest.jpg' ),
		'places' => array(
			array(
				'icon'  => 'park',
				'title' => 'The Whispering Canopy',
				'text'  => 'Lantern-lit boughs where the oldest trees keep the realm’s memory in their rings.',
				'image' => ev_img( 'vessel-canopy.png' ),
				'alt'   => 'A green well of canopy-light, still dripping.',
			),
			array(
				'icon'  => 'water_drop',
				'title' => 'Silvermere Depths',
				'text'  => 'Sunken bells beneath the lake, still keeping a pact the crown tried to forget.',
				'image' => ev_img( 'vessel-silvermere.png' ),
				'alt'   => 'A silver well of lake-water, with a single falling drop.',
			),
			array(
				'icon'  => 'auto_awesome',
				'title' => 'The High Conservatory',
				'text'  => 'A winter house of glass and starlight, where the last threads of prophecy meet.',
				'image' => ev_img( 'vessel-conservatory.png' ),
				'alt'   => 'A violet well of starlight, banded in silver.',
			),
		),
		'familiars' => array(
			'title' => 'Familiars of the path',
			'text'  => 'Not every guide in the realm walks on two feet. These three keep the ways between the wood, the lake, and the starlit house.',
			'items' => array(
				array(
					'name'  => 'Bramble',
					'role'  => 'Canopy familiar',
					'text'  => 'A spiral-tailed squirrel patterned like an old map, who treats the high branches as a private joke.',
					'image' => ev_img( 'familiar-bramble.png' ),
					'alt'   => 'Bramble, a patterned squirrel with a spiral tail.',
				),
				array(
					'name'  => 'Silkwyn',
					'role'  => 'Silk dancer',
					'text'  => 'She crosses the twilight on a golden thread, and every step along it is a small ceremony.',
					'image' => ev_img( 'familiar-silkwyn.png' ),
					'alt'   => 'Silkwyn, a spider in pink slippers, hanging from a golden thread.',
				),
				array(
					'name'  => 'Solwick',
					'role'  => 'Meadow ward',
					'text'  => 'Half hound and half honey-wing, he guards the paths where the light grows thickest.',
					'image' => ev_img( 'familiar-solwick.png' ),
					'alt'   => 'Solwick, a winged hound striped like a honeybee.',
				),
			),
		),
	);
}

/**
 * Character cards and dialogs.
 *
 * @return array<string,mixed>
 */
function ev_home_characters() {
	return array(
		'id'        => 'characters',
		'eyebrow'   => 'The company',
		'title'     => 'The hearts that carry the legend',
		'gathering' => array(
			'image'   => ev_img( 'company-hall.jpg' ),
			'alt'     => 'The company of Elderwood gathered in a timber hall, a squirrel and a small dog among them.',
			'caption' => 'The whole company, between one lesson and the next.',
		),
		'items'     => array(
			array(
				'id'      => 'character-1',
				'name'    => 'Mira Quill',
				'role'    => 'Cartographer',
				'excerpt' => 'A keeper of unfinished trails, with a pencil never far from her hand. She hears the ink whisper when a map is drawn under starlight.',
				'dialog'  => 'Mira charts forgotten paths with a folded page in one hand and a pencil in the other, listening for the ink-whisper that appears under starlight.',
				'image'   => ev_img( 'mira-quill.jpg' ),
				'alt'     => 'Mira Quill, pencil raised, a page of notes in her other hand.',
			),
			array(
				'id'      => 'character-2',
				'name'    => 'Thornwick',
				'role'    => 'Elder of the Greenwood',
				'excerpt' => 'She remembers every promise spoken beneath the canopy, and the greenwood still answers when she says a name.',
				'dialog'  => 'Thornwick keeps the old promises of the wood. The trees answer her, and she does not forget who asked.',
				'image'   => ev_img( 'thornwick.jpg' ),
				'alt'     => 'Thornwick, elder of the greenwood, in a flowered blue sweater and a long green skirt.',
			),
			array(
				'id'      => 'character-3',
				'name'    => 'Elowen Page',
				'role'    => 'Chronicler',
				'excerpt' => 'She carries the realm’s written memory against her chest, and she waits until a page is ready to speak.',
				'dialog'  => 'Elowen keeps one book close and a quill in her hair. She reads only what the forest is willing to let the ink remember.',
				'image'   => ev_img( 'elowen-page.jpg' ),
				'alt'     => 'Elowen Page, a chronicler in purple, holding a closed book, with a quill in her hair.',
			),
			array(
				'id'      => 'character-4',
				'name'    => 'Lumen Vale',
				'role'    => 'Star-Crowned',
				'excerpt' => 'A bright heart of the Starlit Conservatory. She wears its little star-crown as if the light had simply chosen her.',
				'dialog'  => 'Lumen wears the conservatory’s small star-crown, and cold halls grow kinder when she arrives.',
				'image'   => ev_img( 'lumen-vale.jpg' ),
				'alt'     => 'Lumen Vale setting a small star-crown in her gold hair.',
			),
		),
	);
}

/**
 * About the author.
 *
 * @return array<string,mixed>
 */
function ev_home_about() {
	$identity = ev_site_identity();

	return array(
		'id'      => 'about-author',
		'title'   => 'About Eleanor Vance',
		'role'    => 'Author',
		'text'    => $identity['author_name'] . ' writes whimsical, atmospheric fantasy drawn from mist-covered woodlands, antique folklore, and the quiet magic of everyday wonder. When she is not charting a new realm by candlelight, she is on a forest trail with a battered notebook and a pocketful of acorns.',
		'cta'     => array(
			'label' => 'Write a letter',
			'url'   => function_exists( 'ev_contact_url' ) ? ev_contact_url() : home_url( '/contact/' ),
		),
		'stats'   => array(
			array(
				'value' => '1,248',
				'label' => 'Readers who lingered',
			),
			array(
				'value' => '32',
				'label' => 'Lands charted',
			),
			array(
				'value' => '18',
				'label' => 'Seasons told',
			),
		),
		'image'   => ev_img(
			'author.jpg',
			'https://lh3.googleusercontent.com/aida-public/AB6AXuAqf1QAhBILJ9ieAQEJPZWfcGPOENWDWh_J0fDzGnvxWZi5SWvT44XAXrVseb9ZG8pejVl_aP6cvRzXG-A9MJS4mjjX1ZKq9JGo5siAoKjMLTondb-BlgWlj5p1Mo2zcSlGOq-qKT6-vsugrQfrl8qLBoHk8PaxvP8y0Ko9gVhg1wat8-oolLUAKMxDOK5vcZTiLto8kL2Fe6nRQw7e3Ic1BKE1lW3kuMLVDzeItV7J'
		),
		'alt'     => 'Portrait of Eleanor Vance.',
	);
}

/**
 * Newsletter band.
 *
 * @return array<string,string>
 */
function ev_home_letters() {
	return array(
		'id'          => 'letters',
		'title'       => 'Letters from the Realm',
		'text'        => 'A quiet note when a new chapter, a map, or a season is ready to be read.',
		'placeholder' => 'Email address',
		'button'      => 'Join the list',
		'success'     => 'Welcome to the realm — you are on the list.',
	);
}

/**
 * Closing quotation.
 *
 * @return array<string,string>
 */
function ev_home_quote() {
	return array(
		'text' => 'Where the map’s ink first listens for the old adventure.',
		'cite' => 'Mira Quill',
	);
}
