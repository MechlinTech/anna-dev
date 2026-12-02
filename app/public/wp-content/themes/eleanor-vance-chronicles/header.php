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
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<script>
		(function () {
			try {
				if (localStorage.getItem('eleanor-vance-theme') === 'dark') {
					document.documentElement.classList.add('dark');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#fdf9f1] dark:bg-[#14130e] text-[#1c1c17] dark:text-[#fdf9f1] antialiased selection:bg-[#fcc269]/40 selection:text-[#14241c] transition-colors duration-300' ); ?>>
<?php wp_body_open(); ?>
<script>
	if (window.location.hash === '#the-storyteller') {
		window.location.replace(<?php echo wp_json_encode( ev_about_url() ); ?>);
	}
</script>

<header class="fixed top-0 left-0 w-full z-50 bg-[#fdf9f1]/90 dark:bg-[#14130e]/90 backdrop-blur-md border-b border-[#e6dfd1] dark:border-[#2b2a24] shadow-[0_4px_24px_-4px_rgba(20,36,28,0.06)] dark:shadow-[0_12px_32px_-4px_rgba(0,0,0,0.65)] transition-colors duration-300">
	<div class="h-20 max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12 flex items-center justify-between gap-4">
		<!-- Brand & Wordmark -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2.5 shrink-0 group" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php $ev_mark = strtoupper( substr( (string) get_bloginfo( 'name' ), 0, 1 ) ); ?>
			<svg class="ev-logo" viewBox="0 0 40 40" aria-hidden="true">
				<circle cx="20" cy="20" r="19" fill="currentColor"></circle>
				<circle cx="20" cy="20" r="16.15" fill="none" stroke="#e4c27a" stroke-width="0.9"></circle>
				<text x="20" y="26.2" text-anchor="middle" font-family="Playfair Display, Georgia, serif" font-size="18" font-weight="600"><?php echo esc_html( $ev_mark ? $ev_mark : 'A' ); ?></text>
			</svg>
			<span class="font-serif text-[18px] sm:text-[22px] text-[#14241c] dark:text-[#fec46b] tracking-wider font-bold whitespace-nowrap truncate max-w-[8.5rem] sm:max-w-none">
				<?php bloginfo( 'name' ); ?>
			</span>
		</a>

		<!-- Primary Navigation -->
		<nav aria-label="<?php esc_attr_e( 'Primary', 'eleanor-vance' ); ?>" class="hidden lg:flex items-center gap-6">
			<?php
			$nav_items = array(
				'home'              => __( 'Home', 'eleanor-vance' ),
				'the-chronicles'    => __( 'Books', 'eleanor-vance' ),
				'the-realm'         => __( 'World', 'eleanor-vance' ),
				'dramatis-personae' => __( 'Characters', 'eleanor-vance' ),
				'the-storyteller'   => __( 'About', 'eleanor-vance' ),
				'dispatch'          => __( 'Letters', 'eleanor-vance' ),
			);
			foreach ( $nav_items as $slug => $label ) :
				$is_about = ( 'the-storyteller' === $slug );
				$href     = $is_about ? ev_about_url() : home_url( '/#' . $slug );
				$current  = $is_about && is_page( 'about' );
				?>
				<a href="<?php echo esc_url( $href ); ?>" class="ev-nav-link text-[12px] uppercase tracking-[0.16em] font-semibold text-[#434844] dark:text-[#d4c4b2] hover:text-[#14241c] dark:hover:text-[#fec46b] whitespace-nowrap pb-1<?php echo $current ? ' is-active' : ''; ?>"<?php echo $is_about ? ' data-nav="about"' : ''; ?><?php echo $current ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $label ); ?>
				</a>
				<?php
			endforeach;
			?>
		</nav>

		<!-- Actions & Theme Toggle -->
		<div class="flex items-center gap-3 shrink-0">
			<button
				type="button"
				id="ev-theme-toggle"
				aria-label="<?php esc_attr_e( 'Toggle visual theme', 'eleanor-vance' ); ?>"
				class="w-10 h-10 rounded-full bg-[#f1ede6] dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#14241c] dark:text-[#fec46b] hover:border-[#815600] transition-colors shadow-sm cursor-pointer"
			>
				<span class="material-symbols-outlined text-[20px] block dark:hidden">dark_mode</span>
				<span class="material-symbols-outlined text-[20px] hidden dark:block">light_mode</span>
			</button>

			<a
				href="<?php echo esc_url( home_url( '/#the-chronicles' ) ); ?>"
				class="ev-order-btn hidden md:inline-flex items-center justify-center text-[12px] font-semibold uppercase tracking-wider px-5 py-2.5 rounded-full whitespace-nowrap"
			>
				<?php esc_html_e( 'Order Latest Novel', 'eleanor-vance' ); ?>
			</a>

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
	<div id="ev-mobile-menu" class="hidden lg:hidden border-t border-[#e6dfd1] dark:border-[#2b2a24] bg-[#fdf9f1] dark:bg-[#14130e] px-6 py-4 space-y-2 shadow-lg">
		<a href="<?php echo esc_url( home_url( '/#home' ) ); ?>" class="ev-nav-link block py-2 text-[12px] uppercase tracking-[0.16em] font-semibold"><?php esc_html_e( 'Home', 'eleanor-vance' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#the-chronicles' ) ); ?>" class="ev-nav-link block py-2 text-[12px] uppercase tracking-[0.16em] font-semibold"><?php esc_html_e( 'Books', 'eleanor-vance' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#the-realm' ) ); ?>" class="ev-nav-link block py-2 text-[12px] uppercase tracking-[0.16em] font-semibold"><?php esc_html_e( 'World', 'eleanor-vance' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#dramatis-personae' ) ); ?>" class="ev-nav-link block py-2 text-[12px] uppercase tracking-[0.16em] font-semibold"><?php esc_html_e( 'Characters', 'eleanor-vance' ); ?></a>
		<a href="<?php echo esc_url( ev_about_url() ); ?>" class="ev-nav-link block py-2 text-[12px] uppercase tracking-[0.16em] font-semibold<?php echo is_page( 'about' ) ? ' is-active' : ''; ?>" data-nav="about"<?php echo is_page( 'about' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'About', 'eleanor-vance' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#dispatch' ) ); ?>" class="ev-nav-link block py-2 text-[12px] uppercase tracking-[0.16em] font-semibold"><?php esc_html_e( 'Letters', 'eleanor-vance' ); ?></a>
	</div>
</header>

<main class="w-full pt-20 min-h-screen">
