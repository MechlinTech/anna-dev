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
		'characters' => ev_home_characters(),
		'realm'      => ev_home_realm(),
		'about'      => ev_home_about(),
		'cta'        => ev_home_cta(),
	);

	return $content;
}

/**
 * Hero section data.
 *
 * @return array<string,mixed>
 */
function ev_home_hero() {
	$identity = ev_site_identity();

	return array(
		'badge'       => $identity['author_name'],
		'title'       => 'Step Into a World of Wonder, Magic & Adventure',
		'text'        => 'Discover a world of extraordinary characters, magical adventures and unforgettable stories.',
		'primary_cta' => array(
			'label' => 'Explore the Books',
			'url'   => '#books-showcase',
		),
		'secondary_cta' => array(
			'label' => 'Meet the Author',
			'url'   => '#about-author',
		),
		'background'  => ev_img(
			'hero-forest.jpg',
			'https://lh3.googleusercontent.com/aida-public/AB6AXuADbJWFXFwn1XcITwsQWOdG8oh_nCOXW_anj3CfNKhbYPT7-4rx6yKMEMLv_hpmmSEFQAavZf7PYtVdz_cDFZMG6q2j5l5y8L7iOq36QeQJq5pw4NVC5pSP4grCT2VExzvr2mc0NDjlCxvVPm-dtdS044EeVv1r9c7xCvKN-EZdO7hjvTp7olYeFFgrGU9oVdgEmRmeHycO9TozZ8kvkU6qa1b-Mvo8bcXWuWxxTE6E'
		),
		'companion'   => array(
			'label' => 'Companion',
			'name'  => 'Pip, the Lantern Fox',
			'image' => ev_img(
				'companion-fox.jpg',
				'https://lh3.googleusercontent.com/aida-public/AB6AXuArJ-OHqNpoV_VhGL5gEbs4liPLTDKjrcaVfRPIyob1gvIp08tAN9a0Xv_5vk_U053N59anpR65PJAloQMhludhdw8LwJtgTaV99Q4AcVE6afmTKuLRPxP7p3dwjlYDorw3v_6TOrjPbQW5LKb4hMiV5iVN1oNsIveXRK15--ZPURbYuh_aKECEKeZWT4eZWT19NjmUV9_Em7n3rgjBkI2WeeWsnrQRvwOkwq16D067'
			),
			'alt'   => 'Pip the lantern fox.',
		),
		'featured_books' => array(
			array(
				'id'      => 'secondary-left',
				'title'   => 'Bells of Silvermere',
				'image'   => ev_img(
					'hero-book-2.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuDCmehEi_ETNsOtat_u4vnLkllYDy3BjbJh4eT5PNdgm_zS38XIcRWWRDKEIDNzMx6ekIUsi0OWY_1uEmXdU-zGRqSHbR6En_zN_2HHSzICgMoaWcUKLS6Hh-ME6gAhMjbf-ge5opdm2tieixI7EiTlbQls2aWvnSx53KBu4B7aQjrkvHAOyDeVtrCNrvx60eICkNRA8c9-tJw6e-nvrQ--L6AgK6lRsL07WeWRXo6W'
				),
				'alt'     => 'Cover art for Bells of Silvermere.',
				'primary' => false,
			),
			array(
				'id'      => 'secondary-right',
				'title'   => 'The Starlit Conservatory',
				'image'   => ev_img(
					'hero-book-3.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuCPSDnrQsTTwRJN121R04csE-W5EygpltijQdV3QQ_II6xAmODL2SyGI5UqBS2sV0d6FWSjCJ1J7iBRTqCrDWZwOI-Ilthts7yNeD5n10IUrntuBUijJcCkBB3V_Fvbm-hG0bcSk76sIuCQB25yDRcxleGvsdyZbcGejltcGhR7yfRHAAvFxfWfgxmm4m3vBWqxsHtfu2az6pVDyTS5nO03d57FKlyXhDwT1Ttpqu15'
				),
				'alt'     => 'Cover art for The Starlit Conservatory.',
				'primary' => false,
			),
			array(
				'id'      => 'primary',
				'title'   => 'The Whispering Oak',
				'eyebrow' => 'Book I',
				'image'   => ev_img(
					'hero-book-1.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuDnj_s2GFMPE38zrwYA5ece9BCeUVy8-onjtA39UEAAQpxGA7Xj4vViFNQl7IpAvLqsfiWaKjvg4sZ-oFrH4VugHi-XXphCHEOTZbcG4m7wrdVeSQCBNb3pE4JWeJ2HV1mI6U5beDqqV4zQH_IO1UTZ9BxzR3Nidzx9WRbSFaXVizoB0-lhfFZ7-GHS_x-I_mdKtQFvLwK75whVatSGdZHUy2ChoNRvt-Z5pXqWJiON'
				),
				'alt'     => 'Cover art for The Whispering Oak.',
				'primary' => true,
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
		'eyebrow' => '01 / Prologue',
		'title'   => 'Welcome to the Story',
		'text'    => 'Step beyond the edge of the ordinary map into a realm woven from ancient folklore, whispered woodland secrets, and quiet, enduring magic. Here, every turning page reveals lantern-lit clearings, forgotten alliances, and heroes who find their courage in the most unexpected places.',
		'aside'   => 'Written for readers who still believe in the rustle of enchanted leaves and the warmth of a hearthside tale, these stories invite you to linger, wonder, and belong.',
		'image'   => ev_img(
			'welcome-book.jpg',
			'https://lh3.googleusercontent.com/aida-public/AB6AXuDYonEzrjirupCVriuVSTvwl9mzX4P3tEs3JvzSa4tEJeDHvfUBLw5qP94umXpq7OhqrSWEzG2IrUrlvjggmddovKrCG02CGY27zc50lAExrl8dFbBTLWWlisUqkE6AfRBvQSiIr-ACl73AxpvTrMENVTBB1CaAAMVCTELROZAgSH_6_fA1LhqmgRbFrQMy2LLNqXSLCno7ewx3neFuGCGeyqn0HuiczCyiH0FlPZV2'
		),
		'alt'     => 'An open antique book resting on a mossy stone table in a sunlit forest clearing.',
	);
}

/**
 * Book series cards + dialogs.
 *
 * @return array<string,mixed>
 */
function ev_home_books() {
	return array(
		'id'      => 'books-showcase',
		'eyebrow' => '02 / The Chronicles',
		'title'   => 'Discover the Book Series',
		'text'    => 'Begin your journey with the first volume or explore the complete collection of tales from the realm.',
		'items'   => array(
			array(
				'id'       => 'book-1',
				'volume'   => 'Book I',
				'title'    => 'The Whispering Oak',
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
				'excerpt'  => 'Across the Silvermere, ancient bells begin to chime beneath the water, awakening a pact made centuries ago between the woodland spirits and the crown.',
				'dialog'   => 'Sunken bells awaken an ancient pact, drawing woodland spirits and crown alike into a story that begins beneath the waterline.',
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
 * Character cards + dialogs.
 *
 * @return array<string,mixed>
 */
function ev_home_characters() {
	return array(
		'id'      => 'characters',
		'eyebrow' => '03 / Dramatis Personae',
		'title'   => 'Meet the Characters',
		'text'    => 'Every legend is carried by the hearts of those who dare to walk its paths.',
		'items'   => array(
			array(
				'id'     => 'character-1',
				'name'   => 'Mira Quill',
				'role'   => 'The Cartographer',
				'excerpt'=> 'A quiet keeper of forgotten trails who can hear the ink whisper when a map is drawn under starlight.',
				'dialog' => 'Mira charts forgotten trails and listens for the soft ink-whisper that appears when maps are drawn under starlight.',
				'image'  => ev_img(
					'character-1.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuDbSp928o7LI-iS9xpyanFZwLOoO4vuSe6Ff-hQtVhfHjzW40ksorzQH-bJ-x0JM20NP1T_P6YUx5RMsy-lp9vdQsAl9p9M52oY3TiEGpT7FGfPfMCrHZ--Rs_cSZKA6wkX5fF-8sDzi9rzS5ZnycX9qIuui_r0LE6wl-hN3FRbt7iLIW0OYJaX0OjrnjP3tLLmh-bjX1ahwkNqGDCUg1xYnawMEzCsXqEOJoZgH0i2'
				),
				'alt'    => 'Portrait of Mira Quill.',
			),
			array(
				'id'     => 'character-2',
				'name'   => 'Thornwick',
				'role'   => 'Warden of the Oaks',
				'excerpt'=> 'Sworn to protect the ancient roots of the realm, he remembers every promise spoken beneath the canopy.',
				'dialog' => 'Thornwick guards the ancient roots and keeps every promise spoken beneath the canopy.',
				'image'  => ev_img(
					'character-2.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuCsX2s7Fy1yu9xFuk-txUT0tpGyLYfHcKfWRbMWdq5WKG-aIPTjSvM6FzOnwQG4ZALBmPVvkS8zeJxlksEc_xjbShE9Cn83e6Pw8j0O_EX8oYseUN955MyhUgZ2B19mRhJYEAWb_ZOM48rJVBZJyuzu3PwBe6B3EQiL8V8aC1t4yeWFwk5250Z3fsztikj7P6eKZ1Y_wCrxzo23SjBW2cyCFHJ6zrVThdzKMYB9AQoJ'
				),
				'alt'    => 'Portrait of Thornwick.',
			),
			array(
				'id'     => 'character-3',
				'name'   => 'Lumen Vale',
				'role'   => 'The Starlight Alchemist',
				'excerpt'=> 'An inventive tinkerer whose pocket-sized lanterns trap fleeting memories and warm the coldest nights.',
				'dialog' => 'Lumen crafts pocket lanterns that hold fleeting memories and bring warmth to the coldest nights.',
				'image'  => ev_img(
					'character-3.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuB8IU0QUoArAE7ULCj6lYf49OZolx340Afbuh3HN5wOMvKQe-JAtU5fEJHl9Pel1TxtzwmeQ3xK9L6SVLGUow_UZwOhVFlSm4rLeEJEUl1I1UYzclGMBeQMTbdU4H2ms0BlVYt8ueih0M1BX9Q2JUw_DjxQKpCwVFDADKbkVRiQQDOc3ItFJpdQ9B-McRwIpFLePS_xnysSC_C2bLi4xZgHXbt1QXHP5O6MhG-rgU_p'
				),
				'alt'    => 'Portrait of Lumen Vale.',
			),
			array(
				'id'     => 'character-4',
				'name'   => 'Nyx',
				'role'   => 'The Silent Sentinel',
				'excerpt'=> 'A watcher of the twilight borders who speaks only in riddles, yet never fails those in genuine need.',
				'dialog' => 'Nyx watches the twilight borders, answering only in riddles, yet never failing those in genuine need.',
				'image'  => ev_img(
					'character-4.jpg',
					'https://lh3.googleusercontent.com/aida-public/AB6AXuC7oqjQocar8ly8xjC4dgnVnv_MWQf8BkgLZy90nRcg6fbIifU03uNOWYHAcKRZdG_yjVqOkMoehP06eGV0o9V_x_zPGTlKYyGRIvNJcv-78GSP-BZa-nwIablNRO3MfPCtG6pAcyz2YKvj_5KU-umI-Pph6dMK_f1_D3dOfDWVgsmi93Pt1rtC-5WCkrNiObuNJHVCfGYeVkDpolG6QBIXvjLdBG2CMY3cmPLe8_Tq'
				),
				'alt'    => 'Portrait of Nyx.',
			),
		),
	);
}

/**
 * Realm section.
 *
 * @return array<string,mixed>
 */
function ev_home_realm() {
	return array(
		'eyebrow' => '04 / The Realm',
		'title'   => 'Explore the Magical World',
		'text'    => 'From the lantern-lit boughs of Elderwood to the sunken chimes of Silvermere, every corner of this universe is steeped in living lore, seasonal festivals, and quiet wonders waiting to be charted.',
		'cta'     => array(
			'label' => 'Journey Into the Books',
			'url'   => '#books-showcase',
		),
		'image'   => ev_img(
			'realm.jpg',
			'https://lh3.googleusercontent.com/aida-public/AB6AXuBwN-S_nKlJ59yfzC-UWOgZa1_NyoYPNiL4I2Q70bdYO68g1QcTkbYsm9JwXsyysR6SnCWlzrR4ClRG6HsoEug0rqrL7slwjkKNoMwjD58lNIgBvK0ovVMWqVcKKMYCF9Qr4vPHnt_6Bwio-6-K43oj6B2oVCg2oJsSzzuhO8ci4VumJ5jMMe5GaaHnjdp3EwuoTLhTVEJx33mgZJKrCcptN69noLW17OKXQcPLFlOR'
		),
		'alt'     => 'An enchanted valley at dusk with treehouse villages nestled in giant oaks.',
	);
}

/**
 * About author section.
 *
 * @return array<string,mixed>
 */
function ev_home_about() {
	$identity = ev_site_identity();

	return array(
		'id'      => 'about-author',
		'eyebrow' => '05 / The Storyteller',
		'title'   => 'About the Author',
		'text'    => $identity['author_name'] . ' is an author of whimsical, atmospheric fantasy inspired by mist-covered woodlands, antique folklore, and the quiet magic of everyday wonder. When not charting new realms by candlelight, they can be found wandering forest trails with a battered notebook and a pocketful of acorns.',
		'cta'     => array(
			'label' => 'Write to Eleanor',
			'url'   => function_exists( 'ev_contact_url' ) ? ev_contact_url() : home_url( '/contact/' ),
		),
		'image'   => ev_img(
			'author.jpg',
			'https://lh3.googleusercontent.com/aida-public/AB6AXuAqf1QAhBILJ9ieAQEJPZWfcGPOENWDWh_J0fDzGnvxWZi5SWvT44XAXrVseb9ZG8pejVl_aP6cvRzXG-A9MJS4mjjX1ZKq9JGo5siAoKjMLTondb-BlgWlj5p1Mo2zcSlGOq-qKT6-vsugrQfrl8qLBoHk8PaxvP8y0Ko9gVhg1wat8-oolLUAKMxDOK5vcZTiLto8kL2Fe6nRQw7e3Ic1BKE1lW3kuMLVDzeItV7J'
		),
		'alt'     => 'Portrait of Eleanor Vance in a candlelit study.',
	);
}

/**
 * Closing CTA section.
 *
 * @return array<string,mixed>
 */
function ev_home_cta() {
	$hero = ev_home_hero();

	return array(
		'title'      => 'Your Next Great Adventure Awaits',
		'text'       => 'Open the first chapter and step into a world of enchanted forests, timeless friendships, and unforgettable magic.',
		'cta'        => array(
			'label' => 'Discover the Books',
			'url'   => '#books-showcase',
		),
		'background' => $hero['background'],
	);
}
