<?php
/**
 * Feature row: an image on one side, title, text and an optional button on the other.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args {
 *     @type array $section Section data (see ev_section_types()).
 *     @type int   $row     Position among the row-style sections, used to alternate sides.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s = isset( $args['section'] ) ? $args['section'] : array();
if ( empty( $s ) ) {
	return;
}

$look       = ( isset( $s['look'] ) && 'los' === $s['look'] ) ? 'los' : 'classic';
$image_left = ev_section_image_left( $s, isset( $args['row'] ) ? $args['row'] : 0 );
$book       = null;
foreach ( ev_get_chronicles_books() as $candidate ) {
	if ( ! empty( $s['book'] ) && $candidate['id'] === $s['book'] ) {
		$book = $candidate;
		break;
	}
}

// A feature row with no picture of its own shows its book's cover.
$image_value = isset( $s['image'] ) ? $s['image'] : '';
$image_url   = ev_section_image( $s, 'image' );
if ( ! $image_url && $book ) {
	$image_value = $book['cover_token'];
	$image_url   = $book['cover_url'];
}

$image_2_url = function_exists( 'ev_section_image' ) ? ev_section_image( $s, 'image_2' ) : '';
if ( ! $image_2_url && ! empty( $s['image_2'] ) ) {
	$image_2_url = ev_media_url( $s['image_2'], isset( $s['image_2_id'] ) ? $s['image_2_id'] : 0, 'full' );
}

// Cache-bust theme assets so watermark/crop fixes show immediately.
foreach ( array( 'image' => 'image_url', 'image_2' => 'image_2_url' ) as $field => $var ) {
	$token = isset( $s[ $field ] ) ? (string) $s[ $field ] : '';
	$url   = ${$var};
	if ( $url && 0 === strpos( $token, 'theme:' ) && function_exists( 'ev_theme_token_path' ) ) {
		$path = ev_theme_token_path( $token );
		if ( $path && file_exists( $path ) ) {
			${$var} = add_query_arg( 'ver', (string) filemtime( $path ), $url );
		}
	}
}

// The bundled covers are letterboxed, so each one is cropped to its artwork. Uploads are not.
$cover_class = 'is-cover-custom';
if ( empty( $s['image_id'] ) && preg_match( '#^theme:images/book-([a-z\-]+)\.jpe?g$#', (string) $image_value, $cover_match ) ) {
	$cover_class = 'is-cover-' . $cover_match[1];
}
if ( false !== strpos( (string) $image_value, 'book-two-lumps-hardcover' ) ) {
	$cover_class = 'is-cover-hardcover';
}
if ( false !== strpos( (string) $image_value, 'book-two-lumps-coloring' ) ) {
	$cover_class = 'is-cover-coloring';
}

$paragraphs = array_values( array_filter( array_map( 'trim', preg_split( '/\R{2,}/', (string) $s['text'] ) ) ) );
$first      = $paragraphs ? array_shift( $paragraphs ) : '';
$drop_cap   = function_exists( 'mb_substr' ) ? mb_substr( $first, 0, 1 ) : substr( $first, 0, 1 );
$remainder  = function_exists( 'mb_substr' ) ? mb_substr( $first, 1 ) : substr( $first, 1 );

$button_label = (string) $s['button_label'];
$has_button   = '' !== $button_label && ( ( $book && ! empty( $book['editions'] ) ) || '' !== $s['button_url'] );

if ( 'los' === $look ) :
	$side_class = $image_left ? 'ev-los-row--image-left' : 'ev-los-row--image-right';
	$row_class  = 'ev-los-row ' . $side_class . ( $image_2_url ? ' ev-los-row--has-companion' : '' );
	?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="<?php echo esc_attr( $row_class ); ?> scroll-mt-20">
	<?php if ( $image_2_url ) : ?>
		<img
			class="ev-los-row__companion"
			src="<?php echo esc_url( $image_2_url ); ?>"
			alt="<?php echo esc_attr( ! empty( $s['image_2_alt'] ) ? $s['image_2_alt'] : '' ); ?>"
			loading="lazy"
			decoding="async"
		/>
	<?php endif; ?>
	<div class="ev-los-row__inner">
		<div class="ev-los-row__grid">
			<div class="ev-los-row__copy reveal-on-scroll">
				<?php if ( '' !== $s['title'] ) : ?>
					<h2 class="ev-los-row__title"><?php echo esc_html( $s['title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $first ) : ?>
					<p class="ev-los-row__text"><?php echo esc_html( $first ); ?></p>
				<?php endif; ?>
				<?php foreach ( $paragraphs as $paragraph ) : ?>
					<p class="ev-los-row__text"><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
				<?php if ( $has_button ) : ?>
					<div class="ev-los-row__actions">
						<?php if ( $book && ! empty( $book['editions'] ) ) : ?>
							<button
								type="button"
								class="ev-los-btn ev-open-book-btn"
								data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
								data-open-tab="editions"
								aria-label="<?php echo esc_attr( $button_label . ': ' . $book['title'] ); ?>"
							>
								<span class="ev-los-btn__ornament" aria-hidden="true"></span>
								<span class="ev-los-btn__label"><?php echo esc_html( $button_label ); ?></span>
								<span class="ev-los-btn__ornament" aria-hidden="true"></span>
							</button>
						<?php else : ?>
							<a class="ev-los-btn" href="<?php echo esc_url( ev_resolve_url( $s['button_url'] ) ); ?>">
								<span class="ev-los-btn__ornament" aria-hidden="true"></span>
								<span class="ev-los-btn__label"><?php echo esc_html( $button_label ); ?></span>
								<span class="ev-los-btn__ornament" aria-hidden="true"></span>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $image_url ) : ?>
				<div class="ev-los-row__media reveal-on-scroll">
					<figure class="ev-los-row__figure <?php echo esc_attr( $cover_class ); ?>">
						<img
							class="ev-los-row__image"
							src="<?php echo esc_url( $image_url ); ?>"
							alt="<?php echo esc_attr( '' !== $s['image_alt'] ? $s['image_alt'] : $s['title'] ); ?>"
							<?php if ( 'is-cover-coloring' === $cover_class ) : ?>
								width="900"
								height="720"
								decoding="async"
								fetchpriority="high"
							<?php else : ?>
								loading="lazy"
								decoding="async"
							<?php endif; ?>
						/>
					</figure>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
	<?php
	return;
endif;

$button_class = 'ev-buy-btn inline-flex items-center justify-center gap-2 min-h-11 w-full sm:w-auto px-8 py-3.5 rounded-full bg-[#14241c] dark:bg-[#fcc269] text-[#fdf9f1] dark:text-[#14241c] text-[12px] uppercase tracking-wider font-semibold shadow-lg hover:bg-[#26382e] dark:hover:bg-[#fec46b] transition-colors cursor-pointer';
$text_cols    = $image_url ? 'lg:col-span-6' : 'lg:col-span-8 lg:col-start-3';
?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="ev-visvarsa ev-visvarsa--image-<?php echo $image_left ? 'left' : 'right'; ?> relative w-full py-16 sm:py-20 lg:py-28 bg-[#faf6ee] dark:bg-[#1d1c16] border-b border-[#e6dfd1] dark:border-[#2b2a24] scroll-mt-20">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 md:gap-12 items-center">
			<div class="<?php echo esc_attr( $text_cols ); ?> flex flex-col items-start gap-4 order-2 reveal-on-scroll<?php echo $image_left ? ' lg:order-2 lg:pl-6' : ' lg:order-1 lg:pr-6'; ?>">
				<?php if ( '' !== $s['title'] ) : ?>
					<h2 class="font-serif text-[30px] sm:text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1] leading-tight">
						<?php echo esc_html( $s['title'] ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( '' !== $first ) : ?>
					<p class="text-[16px] sm:text-[18px] text-[#434844] dark:text-[#d4c4b2] leading-relaxed">
						<span class="float-left text-5xl font-serif leading-[0.8] pr-3 pt-1 text-[#14241c] dark:text-[#fec46b] font-bold"><?php echo esc_html( $drop_cap ); ?></span><?php echo esc_html( $remainder ); ?>
					</p>
				<?php endif; ?>
				<?php foreach ( $paragraphs as $paragraph ) : ?>
					<p class="text-[16px] sm:text-[18px] text-[#434844] dark:text-[#d4c4b2] leading-relaxed"><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
				<?php if ( $has_button || '' !== $s['price'] ) : ?>
					<div class="mt-2 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5 w-full">
						<?php if ( $has_button && $book && ! empty( $book['editions'] ) ) : ?>
							<button
								type="button"
								class="<?php echo esc_attr( $button_class ); ?> ev-open-book-btn"
								data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
								data-open-tab="editions"
								aria-label="<?php echo esc_attr( $button_label . ': ' . $book['title'] ); ?>"
							>
								<span><?php echo esc_html( $button_label ); ?></span>
								<span class="material-symbols-outlined text-[18px]" aria-hidden="true">east</span>
							</button>
						<?php elseif ( $has_button ) : ?>
							<a class="<?php echo esc_attr( $button_class ); ?>" href="<?php echo esc_url( ev_resolve_url( $s['button_url'] ) ); ?>">
								<span><?php echo esc_html( $button_label ); ?></span>
								<span class="material-symbols-outlined text-[18px]" aria-hidden="true">east</span>
							</a>
						<?php endif; ?>
						<?php if ( '' !== $s['price'] ) : ?>
							<span class="text-[12px] uppercase tracking-wider text-[#737874] dark:text-[#9c8f7e] text-center sm:text-left"><?php echo esc_html( $s['price'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $image_url ) : ?>
				<div class="lg:col-span-6 order-1 reveal-on-scroll<?php echo $image_left ? ' lg:order-1' : ' lg:order-2'; ?>">
					<div class="ev-book-showcase ev-book-showcase--single">
						<figure class="ev-showcase-book is-featured <?php echo esc_attr( $cover_class ); ?>">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( '' !== $s['image_alt'] ? $s['image_alt'] : $s['title'] ); ?>" loading="lazy" />
						</figure>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
