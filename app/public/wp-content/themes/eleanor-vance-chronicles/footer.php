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

<footer class="w-full bg-[#f7f3eb] dark:bg-[#14130e] text-[#1c1c17] dark:text-[#e7e2d9] border-t border-[#e6dfd1] dark:border-[#2b2a24] transition-colors duration-300">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12 py-16 reveal-on-scroll">
		<div class="text-center max-w-2xl mx-auto mb-12">
			<p class="font-serif text-[22px] italic text-[#815600] dark:text-[#fec46b] mb-2">
				<?php esc_html_e( '“Written for readers who keep a lantern lit for the next adventure.”', 'eleanor-vance' ); ?>
			</p>
			<span class="text-[11px] uppercase tracking-widest text-[#737874] dark:text-[#9c8f7e]">
				<?php esc_html_e( 'The Folio Archive', 'eleanor-vance' ); ?>
			</span>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center py-6 border-t border-b border-[#e6dfd1]/80 dark:border-[#2b2a24]">
			<div class="flex flex-col items-center md:items-start gap-1">
				<span class="font-serif text-[22px] text-[#14241c] dark:text-[#fec46b] tracking-wide font-bold">
					<?php bloginfo( 'name' ); ?>
				</span>
				<p class="text-[13px] text-[#434844] dark:text-[#d4c4b2]">
					<?php esc_html_e( 'Chronicles of Eldenmere & Other Speculative Realms', 'eleanor-vance' ); ?>
				</p>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Footer', 'eleanor-vance' ); ?>" class="flex flex-wrap justify-center gap-6">
				<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1" href="<?php echo esc_url( home_url( '/#home' ) ); ?>"><?php esc_html_e( 'Home', 'eleanor-vance' ); ?></a>
				<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1" href="<?php echo esc_url( home_url( '/#the-chronicles' ) ); ?>"><?php esc_html_e( 'Books', 'eleanor-vance' ); ?></a>
				<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1" href="<?php echo esc_url( home_url( '/#the-realm' ) ); ?>"><?php esc_html_e( 'World', 'eleanor-vance' ); ?></a>
				<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1" href="<?php echo esc_url( home_url( '/#dramatis-personae' ) ); ?>"><?php esc_html_e( 'Characters', 'eleanor-vance' ); ?></a>
				<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1<?php echo is_page( 'about' ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( ev_about_url() ); ?>" data-nav="about"<?php echo is_page( 'about' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'About', 'eleanor-vance' ); ?></a>
				<a class="ev-nav-link text-[11px] uppercase tracking-wider text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] dark:hover:text-[#fec46b] font-semibold pb-1" href="<?php echo esc_url( home_url( '/#dispatch' ) ); ?>"><?php esc_html_e( 'Letters', 'eleanor-vance' ); ?></a>
			</nav>

			<div class="flex justify-center md:justify-end items-center gap-3">
				<a aria-label="Dispatch Newsletter" class="w-10 h-10 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] transition-colors shadow-sm" href="<?php echo esc_url( home_url( '/#dispatch' ) ); ?>">
					<span class="material-symbols-outlined text-[20px]">mail</span>
				</a>
				<a aria-label="Visual Lore" class="w-10 h-10 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] transition-colors shadow-sm" href="<?php echo esc_url( home_url( '/#the-realm' ) ); ?>">
					<span class="material-symbols-outlined text-[20px]">photo_camera</span>
				</a>
				<a aria-label="Chronicles" class="w-10 h-10 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] flex items-center justify-center text-[#434844] dark:text-[#d4c4b2] hover:text-[#815600] transition-colors shadow-sm" href="<?php echo esc_url( home_url( '/#the-chronicles' ) ); ?>">
					<span class="material-symbols-outlined text-[20px]">auto_stories</span>
				</a>
			</div>
		</div>

		<div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 text-center text-[13px] text-[#737874] dark:text-[#9c8f7e]">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'eleanor-vance' ); ?></p>
			<p class="text-[11px] uppercase tracking-wider text-[#815600] dark:text-[#fec46b] font-bold">
				<?php esc_html_e( 'Crafted under lantern glow', 'eleanor-vance' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
