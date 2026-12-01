<?php
/**
 * Homepage orchestrator.
 *
 * Assembles sections only. Content lives in inc/content-home.php.
 * Markup for each section lives in template-parts/home/.
 *
 * @package Eleanor_Vance
 */

$home = ev_home_content();

get_header();
?>
<main class="w-full pt-16 bg-surface">
	<div class="flex flex-col w-full">
		<?php
		get_template_part( 'template-parts/home/hero', null, array( 'hero' => $home['hero'] ) );
		get_template_part( 'template-parts/home/welcome', null, array( 'welcome' => $home['welcome'] ) );
		get_template_part( 'template-parts/home/books', null, array( 'books' => $home['books'] ) );
		get_template_part( 'template-parts/home/realm', null, array( 'realm' => $home['realm'] ) );
		get_template_part( 'template-parts/home/characters', null, array( 'characters' => $home['characters'] ) );
		get_template_part( 'template-parts/home/about', null, array( 'about' => $home['about'] ) );
		get_template_part( 'template-parts/home/letters', null, array( 'letters' => $home['letters'] ) );
		get_template_part( 'template-parts/home/quote', null, array( 'quote' => $home['quote'] ) );
		?>
	</div>
</main>

<?php
get_template_part(
	'template-parts/home/dialogs',
	null,
	array(
		'books'      => $home['books'],
		'characters' => $home['characters'],
	)
);

get_footer();
