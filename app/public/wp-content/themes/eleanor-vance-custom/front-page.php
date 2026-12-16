<?php
/**
 * Front page template: The Chronicles of Eldenmere.
 *
 * Sections come from inc/content-eldenmere.php and template-parts/home/eldenmere-*.php.
 * Styles: assets/css/home-eldenmere.css. Behaviour: assets/js/home-eldenmere.js.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home = evc_eldenmere_content();

get_header();
?>
<main id="primary" class="eldenmere-main">
	<?php
	get_template_part( 'template-parts/home/eldenmere-hero', null, array( 'hero' => $home['hero'] ) );
	get_template_part( 'template-parts/home/eldenmere-chronicles', null, array( 'chronicles' => $home['chronicles'] ) );
	get_template_part( 'template-parts/home/eldenmere-bestiary', null, array( 'bestiary' => $home['bestiary'] ) );
	get_template_part( 'template-parts/home/eldenmere-nook', null, array( 'nook' => $home['nook'] ) );
	get_template_part( 'template-parts/home/eldenmere-raven', null, array( 'raven' => $home['raven'] ) );
	?>
</main>
<?php
get_footer();
