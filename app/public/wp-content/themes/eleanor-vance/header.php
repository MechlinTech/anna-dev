<?php
/**
 * Site header shell.
 *
 * Navigation markup lives in template-parts/navigation/.
 *
 * @package Eleanor_Vance
 */

$identity = ev_site_identity();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<link rel="preconnect" href="https://fonts.googleapis.com"/>
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
	<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500&amp;family=Plus+Jakarta+Sans:wght@400;600&amp;display=swap" rel="stylesheet"/>
	<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&amp;display=swap" rel="stylesheet"/>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen' ); ?>>
<?php wp_body_open(); ?>
<?php $header_state = is_front_page() ? 'is-hero' : 'is-solid'; ?>
<header class="site-header fixed top-0 w-full z-50 <?php echo esc_attr( $header_state ); ?>" data-site-header>
	<div class="h-16 max-w-7xl mx-auto px-margin flex items-center justify-between">
		<a class="site-brand inline-flex items-center gap-2 font-headline-sm text-headline-sm tracking-tight" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="inline-block w-2 h-2 rounded-full bg-secondary-container" aria-hidden="true"></span>
			<?php echo esc_html( $identity['author_name'] ); ?>
		</a>

		<?php get_template_part( 'template-parts/navigation/primary' ); ?>

		<div class="flex items-center gap-space-md">
			<a class="hidden sm:flex w-9 h-9 rounded-full bg-secondary-container text-on-secondary-fixed items-center justify-center shadow-sm hover:-translate-y-0.5 transition-transform" href="<?php echo esc_url( home_url( '/#about-author' ) ); ?>" aria-label="About the author">
				<span class="material-symbols-outlined text-[18px]">person</span>
			</a>
			<button id="menu-toggle" class="menu-toggle md:hidden p-space-xs" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">
				<span class="material-symbols-outlined menu-icon" data-menu-icon>menu</span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/navigation/mobile' ); ?>
</header>
