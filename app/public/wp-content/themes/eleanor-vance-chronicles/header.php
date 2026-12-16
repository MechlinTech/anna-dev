<?php
/**
 * Theme Header Template
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth dark">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="color-scheme" content="dark" />
	<meta name="theme-color" content="#14130e" />
	<?php wp_head(); ?>
</head>
<body data-nav="<?php echo esc_attr( ev_current_nav() ); ?>" <?php body_class( 'bg-[#fdf9f1] dark:bg-[#14130e] text-[#1c1c17] dark:text-[#fdf9f1] antialiased selection:bg-[#fcc269]/40 selection:text-[#14241c] transition-colors duration-300' ); ?>>
<?php wp_body_open(); ?>
<script>
	if (window.location.hash === '#the-storyteller') {
		window.location.replace(<?php echo wp_json_encode( ev_books_url() ); ?>);
	}
</script>

<?php if ( ev_is_home2() ) : ?>
	<?php get_template_part( 'template-parts/home-2/nav' ); ?>

<main id="primary" class="eldenmere-main">
<?php else : ?>
<header class="ev-site-header fixed top-0 left-0 w-full z-50 bg-[#fdf9f1]/90 dark:bg-[#14130e]/90 backdrop-blur-md border-b border-[#e6dfd1] dark:border-[#2b2a24] shadow-[0_4px_24px_-4px_rgba(20,36,28,0.06)] dark:shadow-[0_12px_32px_-4px_rgba(0,0,0,0.65)] transition-colors duration-300">
	<div class="ev-site-header__inner max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<?php
		$ev_brand    = function_exists( 'ev_site_brand_name' ) ? ev_site_brand_name() : get_bloginfo( 'name' );
		$ev_wordmark = function_exists( 'ev_theme_wordmark_url' ) ? ev_theme_wordmark_url() : '';
		?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ev-brand ev-brand--header group" aria-label="<?php echo esc_attr( $ev_brand ); ?>">
			<?php if ( $ev_wordmark ) : ?>
				<img
					class="ev-brand__wordmark ev-brand__wordmark--nav"
					src="<?php echo esc_url( $ev_wordmark ); ?>"
					alt="<?php echo esc_attr( $ev_brand ); ?>"
					width="1024"
					height="341"
					decoding="async"
				/>
			<?php else : ?>
				<span class="ev-brand__name font-serif text-[18px] sm:text-[22px] text-[#14241c] dark:text-[#fec46b] tracking-wider font-bold whitespace-nowrap">
					<?php echo esc_html( $ev_brand ); ?>
				</span>
			<?php endif; ?>
		</a>

		<!-- Primary Navigation (centered on desktop) -->
		<nav aria-label="<?php esc_attr_e( 'Primary', 'eleanor-vance' ); ?>" class="ev-site-header__nav hidden lg:flex items-center justify-center gap-7 xl:gap-9">
			<?php foreach ( ev_primary_nav() as $item ) : ?>
				<a href="<?php echo esc_url( $item['url'] ); ?>" class="ev-nav-link text-[12px] uppercase tracking-[0.16em] font-semibold text-[#434844] dark:text-[#d4c4b2] hover:text-[#14241c] dark:hover:text-[#fec46b] whitespace-nowrap pb-1<?php echo $item['current'] ? ' is-active' : ''; ?>" data-nav="<?php echo esc_attr( $item['id'] ); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<!-- Actions (balances logo so nav stays centered) -->
		<div class="ev-site-header__actions flex items-center justify-end gap-3">
			<?php if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_cart_url' ) ) : ?>
				<?php $ev_cart_count = function_exists( 'ev_wc_cart_count' ) ? ev_wc_cart_count() : 0; ?>
				<a
					href="<?php echo esc_url( wc_get_cart_url() ); ?>"
					class="ev-header-cart"
					aria-label="<?php esc_attr_e( 'View shopping cart', 'eleanor-vance' ); ?>"
				>
					<span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span>
					<span class="ev-header-cart__count<?php echo 0 === $ev_cart_count ? ' is-empty' : ''; ?>" data-ev-cart-count><?php echo esc_html( $ev_cart_count ); ?></span>
				</a>
			<?php endif; ?>
			<button
				type="button"
				id="ev-mobile-menu-toggle"
				aria-label="<?php esc_attr_e( 'Toggle Mobile Menu', 'eleanor-vance' ); ?>"
				class="lg:hidden w-10 h-10 rounded-full bg-[#f1ede6] dark:bg-[#21201a] flex items-center justify-center text-[#14241c] dark:text-white border border-[#e6dfd1] dark:border-[#36352f] cursor-pointer"
			>
				<span class="material-symbols-outlined text-[24px]">menu</span>
			</button>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div id="ev-mobile-menu" class="hidden lg:hidden border-t border-black bg-[#0d0d0d] px-6 py-7 shadow-lg">
		<?php foreach ( ev_primary_nav() as $item ) : ?>
			<a href="<?php echo esc_url( $item['url'] ); ?>" class="ev-nav-link ev-mobile-link<?php echo $item['current'] ? ' is-active' : ''; ?>" data-nav="<?php echo esc_attr( $item['id'] ); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a>
		<?php endforeach; ?>
	</div>
</header>

<main class="ev-site-main w-full min-h-screen">
<?php endif; ?>
