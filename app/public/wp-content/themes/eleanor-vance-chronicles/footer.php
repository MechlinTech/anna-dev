<?php
/**
 * Theme Footer Template
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<?php if ( ev_is_home2() ) : ?>
	<?php get_template_part( 'template-parts/home-2/footer' ); ?>
<?php else : ?>
<footer class="w-full bg-[#f7f3eb] dark:bg-[#14130e] text-[#1c1c17] dark:text-[#e7e2d9] border-t border-[#e6dfd1] dark:border-[#2b2a24] transition-colors duration-300">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12 py-16 reveal-on-scroll">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center py-6 border-t border-b border-[#e6dfd1]/80 dark:border-[#2b2a24]">
			<div class="flex flex-col items-center md:items-start gap-3">
				<?php
				$ev_brand         = function_exists( 'ev_site_brand_name' ) ? ev_site_brand_name() : get_bloginfo( 'name' );
				$ev_footer_logo   = function_exists( 'ev_theme_logo_url' ) ? ev_theme_logo_url() : '';
				$ev_footer_mark   = function_exists( 'ev_theme_wordmark_url' ) ? ev_theme_wordmark_url() : '';
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ev-brand ev-brand--footer group" aria-label="<?php echo esc_attr( $ev_brand ); ?>">
					<?php if ( $ev_footer_logo ) : ?>
						<img
							class="ev-brand__logo ev-brand__logo--footer"
							src="<?php echo esc_url( $ev_footer_logo ); ?>"
							alt=""
							width="120"
							height="120"
							loading="lazy"
							decoding="async"
						/>
					<?php endif; ?>
					<?php if ( $ev_footer_mark ) : ?>
						<img
							class="ev-brand__wordmark ev-brand__wordmark--footer"
							src="<?php echo esc_url( $ev_footer_mark ); ?>"
							alt="<?php echo esc_attr( $ev_brand ); ?>"
							width="1024"
							height="148"
							loading="lazy"
							decoding="async"
						/>
					<?php else : ?>
						<span class="ev-brand__name font-serif text-[22px] text-[#14241c] dark:text-[#fec46b] tracking-wide font-bold">
							<?php echo esc_html( $ev_brand ); ?>
						</span>
					<?php endif; ?>
				</a>
				<p class="text-[13px] text-[#434844] dark:text-[#d4c4b2] text-center md:text-left">
					<?php esc_html_e( 'Chronicles of Eldenmere & Other Speculative Realms', 'eleanor-vance' ); ?>
				</p>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Footer', 'eleanor-vance' ); ?>" class="flex flex-wrap justify-center gap-x-6 gap-y-3">
				<?php foreach ( ev_primary_nav() as $item ) : ?>
					<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1<?php echo $item['current'] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>" data-nav="<?php echo esc_attr( $item['id'] ); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>

			<div class="flex justify-center md:justify-end items-center gap-3">
				<a aria-label="<?php esc_attr_e( 'Contact', 'eleanor-vance' ); ?>" class="w-10 h-10 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] transition-colors shadow-sm" href="<?php echo esc_url( ev_contact_url() ); ?>">
					<span class="material-symbols-outlined text-[20px]">mail</span>
				</a>
				<a aria-label="<?php esc_attr_e( 'Instagram', 'eleanor-vance' ); ?>" class="w-10 h-10 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] transition-colors shadow-sm" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">
					<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
						<rect x="3" y="3" width="18" height="18" rx="5"></rect>
						<circle cx="12" cy="12" r="4"></circle>
						<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
					</svg>
				</a>
				<a aria-label="<?php esc_attr_e( 'Books', 'eleanor-vance' ); ?>" class="w-10 h-10 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] transition-colors shadow-sm" href="<?php echo esc_url( ev_books_url() ); ?>">
					<span class="material-symbols-outlined text-[20px]">auto_stories</span>
				</a>
			</div>
		</div>

		<div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 text-center text-[13px] text-[#737874] dark:text-[#9c8f7e]">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( function_exists( 'ev_site_brand_name' ) ? ev_site_brand_name() : get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'eleanor-vance' ); ?></p>
			<p class="text-[11px] uppercase tracking-wider text-[#815600] dark:text-[#fec46b] font-bold">
				<?php esc_html_e( 'Crafted under lantern glow', 'eleanor-vance' ); ?>
			</p>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
