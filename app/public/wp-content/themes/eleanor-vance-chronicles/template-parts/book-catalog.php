<?php
/**
 * Book cards and order dialog, shared by the homepage and the Books page.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$books = ev_get_chronicles_books();
?>

<section id="the-chronicles" class="relative w-full py-24 lg:py-28 bg-[#fdf9f1] dark:bg-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-16 reveal-on-scroll">
			<div>
				<div class="flex items-center gap-3 mb-2">
					<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
					<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php esc_html_e( 'The Chronicles', 'eleanor-vance' ); ?></span>
				</div>
				<?php if ( is_front_page() ) : ?>
					<h2 class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1]">
						<?php esc_html_e( 'Three volumes. One living realm.', 'eleanor-vance' ); ?>
					</h2>
				<?php else : ?>
					<h1 class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1]">
						<?php esc_html_e( 'Three volumes. One living realm.', 'eleanor-vance' ); ?>
					</h1>
				<?php endif; ?>
			</div>
		</div>

		<div class="ev-chronicle-grid">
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
<!-- BOOK PRODUCT DIALOG -->
<div id="ev-book-modal" class="ev-book-dialog" aria-hidden="true">
	<div class="ev-book-dialog__backdrop" data-close-book></div>
	<div class="ev-book-dialog__panel ev-modal-panel" role="dialog" aria-modal="true" aria-labelledby="whispering-oak-title">
		<button type="button" id="ev-modal-close" class="ev-book-dialog__close" aria-label="<?php esc_attr_e( 'Close dialog', 'eleanor-vance' ); ?>">
			<span class="material-symbols-outlined" aria-hidden="true">close</span>
		</button>
		<?php foreach ( $books as $book ) : ?>
			<?php
			$book_label = strtoupper( $book['volume'] ) . ' · ' . strtoupper( $book['series'] );
			$meta_line  = sprintf(
				/* translators: 1: page count, 2: year, 3: ISBN */
				__( '%1$s Pages · Published %2$s · ISBN %3$s', 'eleanor-vance' ),
				$book['pages'],
				$book['published'],
				$book['isbn']
			);
			?>
			<article class="ev-book-sheet" data-book-sheet="<?php echo esc_attr( $book['id'] ); ?>" hidden>
				<div class="ev-book-sheet__media">
					<div class="ev-book-sheet__frame<?php echo 'bells-of-silvermere' === $book['id'] ? ' is-trim' : ''; ?>">
						<img class="ev-book-sheet__cover" src="<?php echo esc_url( $book['cover_url'] ); ?>" alt="<?php echo esc_attr( $book['title'] ); ?>" />
					</div>
					<button type="button" class="ev-listen" data-chord="<?php echo esc_attr( $book['chord_hz'] ); ?>">
						<span class="material-symbols-outlined ev-listen__phones" aria-hidden="true">headphones</span>
						<span class="ev-listen__label"><?php esc_html_e( 'Listen to Sample', 'eleanor-vance' ); ?></span>
						<span class="ev-listen__play" aria-hidden="true">
							<span class="material-symbols-outlined">play_arrow</span>
						</span>
					</button>
				</div>
				<div class="ev-book-sheet__body">
					<p class="ev-book-kicker"><?php echo esc_html( $book_label ); ?></p>
					<h2 class="ev-book-title" id="<?php echo esc_attr( $book['id'] . '-title' ); ?>"><?php echo esc_html( $book['title'] ); ?></h2>
					<p class="ev-book-meta"><?php echo esc_html( $meta_line ); ?></p>

					<div class="ev-book-tabs" role="tablist" aria-label="<?php echo esc_attr( $book['title'] ); ?>">
						<button type="button" class="ev-book-tab is-active" role="tab" id="<?php echo esc_attr( $book['id'] . '-tab-synopsis' ); ?>" aria-selected="true" aria-controls="<?php echo esc_attr( $book['id'] . '-panel-synopsis' ); ?>" data-tab="synopsis"><?php esc_html_e( 'Synopsis', 'eleanor-vance' ); ?></button>
						<button type="button" class="ev-book-tab" role="tab" id="<?php echo esc_attr( $book['id'] . '-tab-chapter' ); ?>" aria-selected="false" aria-controls="<?php echo esc_attr( $book['id'] . '-panel-chapter' ); ?>" data-tab="chapter" tabindex="-1"><?php esc_html_e( 'Read Chapter I', 'eleanor-vance' ); ?></button>
						<button type="button" class="ev-book-tab" role="tab" id="<?php echo esc_attr( $book['id'] . '-tab-editions' ); ?>" aria-selected="false" aria-controls="<?php echo esc_attr( $book['id'] . '-panel-editions' ); ?>" data-tab="editions" tabindex="-1"><?php esc_html_e( 'Editions & Order', 'eleanor-vance' ); ?></button>
					</div>

					<div class="ev-book-panel is-active" role="tabpanel" id="<?php echo esc_attr( $book['id'] . '-panel-synopsis' ); ?>" aria-labelledby="<?php echo esc_attr( $book['id'] . '-tab-synopsis' ); ?>" data-panel="synopsis">
						<p class="ev-book-copy"><?php echo esc_html( $book['synopsis'] ); ?></p>
						<blockquote class="ev-book-highlight">
							<p class="ev-book-highlight__label"><?php echo esc_html( sprintf( __( 'Audiobook highlight · Narrated by %s', 'eleanor-vance' ), $book['narrator'] ) ); ?></p>
							<p class="ev-book-highlight__quote"><?php echo esc_html( '“' . $book['transcript'] . '”' ); ?></p>
						</blockquote>
						<div class="ev-book-actions">
							<button type="button" class="ev-book-btn ev-book-btn--solid" data-go-tab="chapter"><?php esc_html_e( 'Read Chapter I Excerpt', 'eleanor-vance' ); ?></button>
							<button type="button" class="ev-book-btn ev-book-btn--ghost" data-go-tab="editions"><?php esc_html_e( 'Select Collector Edition', 'eleanor-vance' ); ?></button>
						</div>
					</div>

					<div class="ev-book-panel" role="tabpanel" id="<?php echo esc_attr( $book['id'] . '-panel-chapter' ); ?>" aria-labelledby="<?php echo esc_attr( $book['id'] . '-tab-chapter' ); ?>" data-panel="chapter" hidden>
						<h3 class="ev-chapter-title"><?php echo esc_html( $book['chapter_title'] ); ?></h3>
						<div class="ev-chapter">
							<?php foreach ( $book['chapter'] as $index => $paragraph ) : ?>
								<p <?php echo 0 === $index ? 'class="ev-dropcap"' : ''; ?>><?php echo esc_html( $paragraph ); ?></p>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="ev-book-panel" role="tabpanel" id="<?php echo esc_attr( $book['id'] . '-panel-editions' ); ?>" aria-labelledby="<?php echo esc_attr( $book['id'] . '-tab-editions' ); ?>" data-panel="editions" hidden>
						<div class="ev-editions">
							<?php foreach ( $book['editions'] as $edition_index => $edition ) : ?>
								<button type="button" class="ev-edition<?php echo 0 === $edition_index ? ' is-selected' : ''; ?>" data-edition-name="<?php echo esc_attr( $edition['name'] ); ?>" data-edition-price="<?php echo esc_attr( $edition['price'] ); ?>">
									<span class="ev-edition__name"><?php echo esc_html( $edition['name'] ); ?></span>
									<span class="ev-edition__price"><?php echo esc_html( $edition['price'] ); ?></span>
									<span class="ev-edition__detail"><?php echo esc_html( $edition['detail'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
						<button type="button" class="ev-reserve" data-reserve>
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: edition name, 2: price */
									__( 'Buy Now · %1$s · %2$s', 'eleanor-vance' ),
									$book['editions'][0]['name'],
									$book['editions'][0]['price']
								)
							);
							?>
						</button>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</div>
