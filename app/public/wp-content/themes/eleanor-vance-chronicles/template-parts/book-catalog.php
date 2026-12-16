<?php
/**
 * Book cards, shared by the homepage and the Books page. The order dialog lives in book-modal.php.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$books = function_exists( 'ev_get_shop_books' ) ? ev_get_shop_books() : ev_get_chronicles_books();
$sec   = isset( $args['section'] ) ? $args['section'] : array();

// Section settings come from the admin; the Shop page shows the single active volume.
$cat_label = isset( $sec['label'] ) ? $sec['label'] : __( 'The Chronicles', 'eleanor-vance' );
$cat_title = isset( $sec['title'] ) ? $sec['title'] : __( 'One volume. One living realm.', 'eleanor-vance' );
$cat_tag   = isset( $args['h1'] ) ? ( $args['h1'] ? 'h1' : 'h2' ) : ( is_front_page() ? 'h2' : 'h1' );
$cat_id    = isset( $sec['anchor'] ) ? $sec['anchor'] : 'the-chronicles';
?>

<section<?php echo $cat_id ? ' id="' . esc_attr( $cat_id ) . '"' : ''; ?> class="relative w-full py-24 lg:py-28 bg-[#fdf9f1] dark:bg-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-16 reveal-on-scroll">
			<div>
				<?php if ( '' !== $cat_label ) : ?>
					<div class="flex items-center gap-3 mb-2">
						<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
						<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php echo esc_html( $cat_label ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $cat_title ) : ?>
					<<?php echo esc_html( $cat_tag ); ?> class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1]">
						<?php echo esc_html( $cat_title ); ?>
					</<?php echo esc_html( $cat_tag ); ?>>
				<?php endif; ?>
			</div>
		</div>

		<div class="ev-chronicle-grid<?php echo 1 === count( $books ) ? ' ev-chronicle-grid--single' : ''; ?>">
			<?php foreach ( $books as $book ) : ?>
				<article class="ev-card ev-book-card group flex flex-col rounded-2xl bg-white dark:bg-[#1d1c16] border border-[#e6dfd1] dark:border-[#36352f] overflow-hidden shadow-md reveal-on-scroll" data-book-id="<?php echo esc_attr( $book['id'] ); ?>" tabindex="0">
					<div class="ev-chronicle-cover<?php echo 'bells-of-silvermere' === $book['id'] ? ' ev-chronicle-cover--trim' : ''; ?>">
						<img src="<?php echo esc_url( $book['cover_url'] ); ?>" alt="<?php echo esc_attr( $book['title'] ); ?>" referrerpolicy="no-referrer" />
						<div class="ev-chronicle-badge"><?php echo esc_html( $book['volume'] ); ?></div>
					</div>
					<div class="p-6 flex flex-col flex-grow justify-between gap-4">
						<div>
							<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php echo esc_html( $book['series'] ); ?></span>
							<h3 class="font-serif text-[22px] font-bold text-[#14241c] dark:text-[#fdf9f1] mt-1"><?php echo esc_html( $book['title'] ); ?></h3>
							<p class="text-[15px] text-[#434844] dark:text-[#d4c4b2] mt-2"><?php echo esc_html( $book['synopsis'] ); ?></p>
						</div>
						<div class="pt-3 border-t border-[#f1ede6] dark:border-[#2b2a24] space-y-3">
							<div class="p-3 rounded-xl bg-[#faf6ee] dark:bg-[#21201a] border border-[#e6dfd1]/80 dark:border-[#36352f] flex items-center justify-between gap-3">
								<span class="text-[13px] text-[#434844] dark:text-[#d4c4b2] truncate">
									<?php echo esc_html( 'Sample narrated by ' . $book['narrator'] ); ?>
								</span>
								<button
									type="button"
									class="ev-audio-btn w-8 h-8 rounded-full bg-[#14241c] dark:bg-[#fec46b] text-white dark:text-[#14241c] flex items-center justify-center shrink-0 cursor-pointer"
									data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
									data-chord="<?php echo esc_attr( $book['chord_hz'] ); ?>"
									data-transcript="<?php echo esc_attr( $book['transcript'] ); ?>"
									aria-label="<?php echo esc_attr( 'Play sample for ' . $book['title'] ); ?>"
								>
									<span class="material-symbols-outlined text-[18px]">play_arrow</span>
								</button>
							</div>
							<div class="flex items-center justify-between gap-3">
								<button
									type="button"
									class="ev-open-book-btn inline-flex items-center gap-1 text-[12px] font-bold text-[#815600] dark:text-[#fec46b] cursor-pointer"
									data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
									data-open-tab="chapter"
								>
									<span><?php esc_html_e( 'Read Excerpt', 'eleanor-vance' ); ?></span>
									<span class="material-symbols-outlined text-[18px]">east</span>
								</button>
								<span class="text-[11px] text-[#737874] dark:text-[#9c8f7e] text-right"><?php echo esc_html( $book['price'] ); ?></span>
							</div>
							<?php if ( ! empty( $book['editions'] ) ) : ?>
								<button
									type="button"
									class="ev-buy-btn ev-open-book-btn w-full inline-flex items-center justify-center min-h-11 px-5 py-3 rounded-full bg-[#14241c] dark:bg-[#fcc269] text-[#fdf9f1] dark:text-[#14241c] text-[12px] uppercase tracking-wider font-semibold cursor-pointer"
									data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
									data-open-tab="editions"
								>
									<?php esc_html_e( 'Buy Now', 'eleanor-vance' ); ?>
								</button>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php ev_render_book_modal(); ?>
