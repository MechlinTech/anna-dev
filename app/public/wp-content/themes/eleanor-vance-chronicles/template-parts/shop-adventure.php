<?php
/**
 * Shop sales page — Book One synopsis, cover, and Chapter One.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$book = null;
foreach ( ev_get_chronicles_books() as $candidate ) {
	if ( 'whispering-oak' === $candidate['id'] ) {
		$book = $candidate;
		break;
	}
}

if ( ! $book ) {
	return;
}

$cover_url = ! empty( $book['cover_url'] ) ? $book['cover_url'] : '';
if ( $cover_url && ! empty( $book['cover_token'] ) && 0 === strpos( (string) $book['cover_token'], 'theme:' ) ) {
	$path = function_exists( 'ev_theme_token_path' ) ? ev_theme_token_path( $book['cover_token'] ) : '';
	if ( $path && file_exists( $path ) ) {
		$cover_url = add_query_arg( 'ver', (string) filemtime( $path ), $cover_url );
	}
}

$author    = ! empty( $book['author'] ) ? $book['author'] : ( function_exists( 'ev_site_brand_name' ) ? ev_site_brand_name() : 'David Lee Schary' );
$synopsis  = array_values( array_filter( array_map( 'trim', preg_split( '/\R{2,}/', (string) $book['synopsis'] ) ) ) );
$chapter   = ! empty( $book['chapter'] ) && is_array( $book['chapter'] ) ? $book['chapter'] : array();
$chapter_h = ! empty( $book['chapter_title'] ) ? $book['chapter_title'] : __( 'Chapter One', 'eleanor-vance' );
// Prefer a clean on-page chapter heading.
$chapter_name = __( 'The Missing Princess', 'eleanor-vance' );
?>
<section class="ev-shop-sales" id="shop">
	<div class="ev-shop-sales__hero">
		<div class="ev-shop-sales__hero-inner">
			<div class="ev-shop-sales__copy reveal-on-scroll">
				<p class="ev-shop-sales__eyebrow"><?php echo esc_html( $book['volume'] ); ?></p>
				<h1 class="ev-shop-sales__title"><?php echo esc_html( $book['title'] ); ?></h1>
				<p class="ev-shop-sales__author"><?php echo esc_html( $author ); ?></p>
				<?php if ( ! empty( $book['editions'] ) ) : ?>
					<button
						type="button"
						class="ev-shop-sales__buy ev-open-book-btn"
						data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
						aria-haspopup="dialog"
					>
						<?php esc_html_e( 'Buy the Book', 'eleanor-vance' ); ?>
					</button>
				<?php endif; ?>
				<a class="ev-shop-sales__jump" href="#chapter-one"><?php esc_html_e( 'Read Chapter One', 'eleanor-vance' ); ?></a>
			</div>

			<?php if ( $cover_url ) : ?>
				<figure class="ev-shop-sales__cover ev-shop-sales__cover--coloring reveal-on-scroll">
					<img
						src="<?php echo esc_url( $cover_url ); ?>"
						alt="<?php echo esc_attr( $book['title'] ); ?>"
						width="900"
						height="720"
						decoding="async"
						fetchpriority="high"
					/>
				</figure>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $synopsis ) : ?>
		<section class="ev-shop-sales__synopsis" id="synopsis" aria-labelledby="shop-synopsis-heading">
			<div class="ev-shop-sales__panel reveal-on-scroll">
				<h2 id="shop-synopsis-heading" class="ev-shop-sales__heading"><?php esc_html_e( 'Synopsis', 'eleanor-vance' ); ?></h2>
				<div class="ev-shop-sales__prose">
					<?php foreach ( $synopsis as $para ) : ?>
						<p><?php echo esc_html( $para ); ?></p>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $chapter ) : ?>
		<section class="ev-shop-sales__chapter" id="chapter-one" aria-labelledby="shop-chapter-heading">
			<div class="ev-shop-sales__panel reveal-on-scroll">
				<p class="ev-shop-sales__chapter-label"><?php esc_html_e( 'Read Chapter One', 'eleanor-vance' ); ?></p>
				<h2 id="shop-chapter-heading" class="ev-shop-sales__heading ev-shop-sales__heading--chapter"><?php echo esc_html( $chapter_name ); ?></h2>
				<div class="ev-shop-sales__prose ev-shop-sales__prose--chapter">
					<?php foreach ( $chapter as $index => $para ) : ?>
						<?php if ( 7 === $index ) : ?>
							<blockquote class="ev-shop-sales__letter"><?php echo esc_html( $para ); ?></blockquote>
						<?php else : ?>
							<p><?php echo esc_html( $para ); ?></p>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
				<?php if ( ! empty( $book['editions'] ) ) : ?>
					<div class="ev-shop-sales__chapter-cta">
						<button
							type="button"
							class="ev-shop-sales__buy ev-open-book-btn"
							data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
							aria-haspopup="dialog"
						>
							<?php esc_html_e( 'Buy the Book', 'eleanor-vance' ); ?>
						</button>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>
</section>
<?php
ev_render_book_modal();
