<?php
/**
 * Site header shell.
 *
 * Navigation markup lives in template-parts/navigation/.
 *
 * @package Eleanor_Vance
 */

$identity = ev_site_identity();
$contact  = function_exists( 'ev_contact_url' ) ? ev_contact_url() : home_url( '/contact/' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<link rel="preconnect" href="https://fonts.googleapis.com"/>
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
	<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
	<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&amp;display=swap" rel="stylesheet"/>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen' ); ?>>
<?php wp_body_open(); ?>
<header class="site-header is-solid fixed top-0 w-full z-50" data-site-header>
	<div class="header-bar max-w-7xl mx-auto px-margin flex items-center justify-between gap-3">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand-mark" aria-hidden="true">EV</span>
			<span class="brand-name"><?php echo esc_html( $identity['author_name'] ); ?></span>
		</a>

		<?php get_template_part( 'template-parts/navigation/primary' ); ?>

		<div class="flex items-center gap-2 shrink-0">
			<a class="btn btn-gold btn-sm header-contact hidden lg:inline-flex" href="<?php echo esc_url( $contact ); ?>">
				<?php echo esc_html__( 'Contact', 'eleanor-vance' ); ?>
			</a>
			<button id="menu-toggle" class="menu-toggle lg:hidden" type="button" aria-label="<?php echo esc_attr__( 'Open menu', 'eleanor-vance' ); ?>" aria-expanded="false" aria-controls="mobile-nav">
				<span class="material-symbols-outlined menu-icon" data-menu-icon>menu</span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/navigation/mobile' ); ?>
</header>
