<?php
/**
 * Site header template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$identity = evc_site_identity();
$contact  = function_exists( 'evc_contact_url' ) ? evc_contact_url() : home_url( '/contact/' );
$initials = strtoupper( substr( (string) $identity['author_name'], 0, 2 ) );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen' . ( is_front_page() ? ' eldenmere-page' : '' ) ); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'eleanor-vance-custom' ); ?></a>

<?php if ( is_front_page() ) : ?>
	<?php get_template_part( 'template-parts/navigation/eldenmere' ); ?>
<?php else : ?>
<header class="site-header is-solid fixed top-0 w-full z-50" data-site-header>
	<div class="header-bar max-w-7xl mx-auto px-margin flex items-center justify-between gap-3">
		<div class="site-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark" aria-hidden="true"><?php echo esc_html( $initials ? $initials : 'EV' ); ?></span>
					<span class="brand-name"><?php echo esc_html( $identity['author_name'] ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/navigation/primary' ); ?>

		<div class="flex items-center gap-2 shrink-0">
			<?php
			if ( function_exists( 'evc_header_cart_link' ) && class_exists( 'WooCommerce' ) ) {
				evc_header_cart_link();
			}
			?>
			<a class="btn btn-gold btn-sm header-contact hidden lg:inline-flex" href="<?php echo esc_url( $contact ); ?>">
				<?php esc_html_e( 'Contact', 'eleanor-vance-custom' ); ?>
			</a>
			<button
				id="menu-toggle"
				class="menu-toggle lg:hidden"
				type="button"
				aria-label="<?php esc_attr_e( 'Open menu', 'eleanor-vance-custom' ); ?>"
				aria-expanded="false"
				aria-controls="mobile-nav"
			>
				<span class="material-symbols-outlined menu-icon" data-menu-icon>menu</span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/navigation/mobile' ); ?>
</header>
<?php endif; ?>
