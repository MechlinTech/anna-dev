<?php
/**
 * Book product / order dialog. Needed on any page that has Buy Now or book buttons.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$books = function_exists( 'ev_get_shop_books' ) ? ev_get_shop_books() : ev_get_chronicles_books();
?>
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
			<?php
			$modal_cover = ! empty( $book['modal_cover_url'] ) ? $book['modal_cover_url'] : $book['cover_url'];
			$frame_class = 'ev-book-sheet__frame';
			if ( 'bells-of-silvermere' === $book['id'] ) {
				$frame_class .= ' is-trim';
			}
			if ( false !== strpos( (string) $modal_cover, 'coloring' ) ) {
				$frame_class .= ' is-static-coloring';
			} elseif ( false !== strpos( (string) $modal_cover, 'clear' ) || false !== strpos( (string) $modal_cover, 'hardcover' ) ) {
				$frame_class .= ' is-static-clear';
			}
			?>
			<article class="ev-book-sheet" data-book-sheet="<?php echo esc_attr( $book['id'] ); ?>" hidden>
				<div class="ev-book-sheet__media">
					<div class="<?php echo esc_attr( $frame_class ); ?>">
						<img
							class="ev-book-sheet__cover"
							src="<?php echo esc_url( $modal_cover ); ?>"
							alt="<?php echo esc_attr( $book['title'] ); ?>"
							width="480"
							height="677"
							decoding="async"
						/>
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

					<?php
					$wc_editions = function_exists( 'ev_wc_editions_for_book' ) ? ev_wc_editions_for_book( $book['id'] ) : array();
					$editions    = ! empty( $wc_editions ) ? $wc_editions : $book['editions'];
					?>
					<div class="ev-book-panel" role="tabpanel" id="<?php echo esc_attr( $book['id'] . '-panel-editions' ); ?>" aria-labelledby="<?php echo esc_attr( $book['id'] . '-tab-editions' ); ?>" data-panel="editions" hidden>
						<div class="ev-editions">
							<?php foreach ( $editions as $edition_index => $edition ) : ?>
								<button
									type="button"
									class="ev-edition<?php echo 0 === $edition_index ? ' is-selected' : ''; ?>"
									data-edition-name="<?php echo esc_attr( $edition['name'] ); ?>"
									data-edition-price="<?php echo esc_attr( $edition['price'] ); ?>"
									<?php if ( ! empty( $edition['add_to_cart_url'] ) ) : ?>
										data-add-to-cart-url="<?php echo esc_url( $edition['add_to_cart_url'] ); ?>"
									<?php endif; ?>
								>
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
									$editions[0]['name'],
									$editions[0]['price']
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
