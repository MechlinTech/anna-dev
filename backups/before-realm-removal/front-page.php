<?php
/**
 * Front Page Template - Chronicles of Eldenmere
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$books = ev_get_chronicles_books();
$art   = get_template_directory_uri() . '/assets/images';

$hero_bg     = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCN81IA41OvzFccIFtuFCbAIcl1FMXDTCqnEpjK5g6jKmrFXCYNm1sBQ_7gCBFtRffWloty2b3MAu13XtM0DYdvax8zWX8cC0V9lKHE-xWWkEZWt00z49-NeytYuzqA8mPARqpsEIKlqwmD9tLHtb0sUnN5KsfGLkSzRYXhUbW_Q0NqJH74TQTs5yhgb8UjR7f7m2uNx8CMzU7EXCaiw_YDcVVxgV4fsSVTi8N2j9U';
$book_left   = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlJBDWAFKVpYMDSGf6UNKFJviM4b3u10LfURZ2YtgtGvRhFxNPuO-GV5T9po1NuZLjyO9DYSWRoRxxAFMx_iS7b0e4mPPjDfK4e48ZK3RtdFNEbFeHYHNFrN1mxpWg6IqcqcvqBUm3IBPGYVWNcVe7FWsehAmRYaPGRI8bfP0UHt21hA46d-6yX7-x1knUdVFfHXbAurCwnfkrmeX2aSsnWD4cT923dPOkxpLdsbk';
$book_right  = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCX1zwlNDMwCNG3ONnslF4jVx3-WLQ7-0BnZpb71bM84n4YXSpPJtuYXYNblFtjNavquLwsR8AzdzQGV49UG2e1ZhNAVSMSVpRU5fKEpwS3owDmTMceROZ3jQz6WzlZq39OxgmIyfBGAhmU9d_XyHqt4JS-wfDcye8aDGK94EjVYfDB3-Jgn9ox_MKeL31yVo86MwldtljzogL8JS-K2QN1Fb4piEseS6Xb0n_Qqgs';
$folio_img   = $art . '/company-hall.jpg';
$author_img  = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBxF66I-EjYidumcNMGr0hg_Ugt4xMywv5Q90JyyM0Wct1blM4MLezUNChHDMjJ5SuOY6vkSs5K6aoocsG5d_9-55im20CLyU4IkEjEhHbGFDMqULBVu-oe4S4eOy6686X000ExWRlFZmOzYyGMlln14TUQSxF3yE4E4Nb1KzqpEprop0LAv_pcunWgmadYOuf6X7Z9tGeR5P7RnV4UVtK6AfoAOi5JmW26DtWnGJs';


?>

<!-- SECTION 1: HERO -->
<section id="home" class="relative w-full overflow-hidden -mt-20 pt-28 sm:pt-32 pb-16 md:pb-28 lg:pb-36 bg-gradient-to-b from-[#f7f3eb] via-[#fdf9f1] to-[#fdf9f1] dark:from-[#14130e] dark:to-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="ev-hero-media absolute inset-0 pointer-events-none" aria-hidden="true">
		<div class="ev-hero-fallback absolute inset-0 bg-cover bg-center scale-105" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');"></div>
		<?php $hero_video = function_exists( 'ev_hero_video_uri' ) ? ev_hero_video_uri() : ''; ?>
		<?php if ( $hero_video ) : ?>
			<video
				class="ev-hero-video absolute inset-0 h-full w-full object-cover scale-105"
				data-hero-video
				muted
				loop
				playsinline
				preload="none"
				poster="<?php echo esc_url( $hero_bg ); ?>"
			>
				<source data-src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4" />
			</video>
		<?php endif; ?>
		<div class="ev-hero-scrim absolute inset-0"></div>
	</div>
	<div class="relative z-10 max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center lg:min-h-[700px]">
			<div class="lg:col-span-7 flex flex-col items-start gap-4 text-left reveal-on-scroll is-visible">
				<h1 class="font-serif text-4xl sm:text-5xl lg:text-[58px] font-semibold tracking-tight text-[#14241c] dark:text-[#fdf9f1] leading-[1.12]">
					<?php esc_html_e( 'Where forests remember', 'eleanor-vance' ); ?>
					<span class="italic text-[#815600] dark:text-[#fec46b] font-normal"><?php esc_html_e( 'every secret.', 'eleanor-vance' ); ?></span>
				</h1>

				<p class="text-[18px] text-[#434844] dark:text-[#d4c4b2] max-w-xl leading-relaxed">
					<?php esc_html_e( 'Immerse yourself in atmospheric fantasy shaped by ancient folklore, whispered woodland pacts, and lantern-lit courage across the storied lands of Eldenmere.', 'eleanor-vance' ); ?>
				</p>

				<div class="flex flex-wrap items-center gap-4 pt-3">
					<a class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#14241c] dark:bg-[#fcc269] text-[#fdf9f1] dark:text-[#14241c] text-[12px] uppercase tracking-wider font-semibold shadow-lg hover:bg-[#26382e] transition-all" href="#the-chronicles">
						<span><?php esc_html_e( 'Explore The Chronicles', 'eleanor-vance' ); ?></span>
						<span class="material-symbols-outlined text-[18px]">east</span>
					</a>
					<a class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] text-[#14241c] dark:text-[#fdf9f1] text-[12px] uppercase tracking-wider font-semibold shadow-sm" href="<?php echo esc_url( ev_about_url() ); ?>">
						<span class="material-symbols-outlined text-[18px] text-[#815600] dark:text-[#fec46b]">menu_book</span>
						<span><?php esc_html_e( 'Meet The Storyteller', 'eleanor-vance' ); ?></span>
					</a>
				</div>
			</div>

			<div class="lg:col-span-5 relative flex justify-center items-center mt-6 lg:mt-0 reveal-on-scroll">
				<div class="ev-hero-fan">
					<div class="ev-hero-book ev-hero-book--familiar ev-book-left">
						<img src="<?php echo esc_url( $art . '/familiar-bramble.png' ); ?>" alt="<?php esc_attr_e( 'Bramble, a canopy familiar: an ember-orange squirrel with a patterned tail.', 'eleanor-vance' ); ?>" loading="eager" />
					</div>
					<div class="ev-hero-book ev-hero-book--familiar ev-book-right">
						<img src="<?php echo esc_url( $art . '/familiar-solwick.png' ); ?>" alt="<?php esc_attr_e( 'Solwick, a winged hound striped like a honeybee.', 'eleanor-vance' ); ?>" loading="eager" />
					</div>
					<div class="ev-hero-book ev-hero-book--familiar ev-book-center">
						<img src="<?php echo esc_url( $art . '/familiar-silkwyn.png' ); ?>" alt="<?php esc_attr_e( 'Silkwyn, a silk dancer: a pink-petalled spider hanging from a golden thread.', 'eleanor-vance' ); ?>" loading="eager" />
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 2: BOOK SHOWCASE ROWS (content left / content right / content left) -->
<?php
$showcase_rows = array(
	array(
		'image_side' => 'right',
		'book'       => 0,
	),
	array(
		'image_side' => 'left',
		'book'       => 1,
	),
	array(
		'image_side' => 'right',
		'book'       => 2,
	),
);

foreach ( $showcase_rows as $showcase_index => $showcase_row ) {
	get_template_part(
		'template-parts/showcase-row',
		null,
		array(
			'id'         => 'visvarsa-' . ( $showcase_index + 1 ),
			'image_side' => $showcase_row['image_side'],
			'book'       => $showcase_row['book'],
		)
	);
}
?>
<!-- SECTION 3: THE CHRONICLES -->
<?php get_template_part( 'template-parts/book-catalog' ); ?>


<!-- SECTION 4: THE REALM -->
<section id="the-realm" class="ev-realm">
	<div class="ev-realm__atmosphere" aria-hidden="true"></div>
	<div class="ev-realm__inner">
		<header class="ev-realm__intro reveal-on-scroll">
			<span class="ev-realm__kicker"><?php esc_html_e( 'The Realm', 'eleanor-vance' ); ?></span>
			<h2><?php esc_html_e( 'Elderwood, Silvermere, and the paths between', 'eleanor-vance' ); ?></h2>
			<p><?php esc_html_e( 'Three places keep the realm alive. Each has a vessel of its own light, and a familiar who knows the road.', 'eleanor-vance' ); ?></p>
		</header>

		<div class="ev-realm__grid">
			<article class="ev-card ev-realm-card ev-realm-card--canopy reveal-on-scroll">
				<div class="ev-realm-stage">
					<img src="<?php echo esc_url( $art . '/vessel-canopy.png' ); ?>" alt="<?php esc_attr_e( 'A green well of canopy-light.', 'eleanor-vance' ); ?>" />
				</div>
				<span class="ev-realm-card__label"><?php esc_html_e( 'Canopy Region', 'eleanor-vance' ); ?></span>
				<h3><?php esc_html_e( 'The Whispering Canopy', 'eleanor-vance' ); ?></h3>
				<p><?php esc_html_e( 'Ancient oak boughs wide as carriage roads where dryads store memories inside amber spheres.', 'eleanor-vance' ); ?></p>
			</article>
			<article class="ev-card ev-realm-card ev-realm-card--lake reveal-on-scroll">
				<div class="ev-realm-stage">
					<img src="<?php echo esc_url( $art . '/vessel-silvermere.png' ); ?>" alt="<?php esc_attr_e( 'A silver well of the lake.', 'eleanor-vance' ); ?>" />
				</div>
				<span class="ev-realm-card__label"><?php esc_html_e( 'The Sunken Spire', 'eleanor-vance' ); ?></span>
				<h3><?php esc_html_e( 'Silvermere Depths', 'eleanor-vance' ); ?></h3>
				<p><?php esc_html_e( 'A mirror-still mountain lake guarding drowned bronze bell-towers from the first age.', 'eleanor-vance' ); ?></p>
			</article>
			<article class="ev-card ev-realm-card ev-realm-card--stars reveal-on-scroll">
				<div class="ev-realm-stage">
					<img src="<?php echo esc_url( $art . '/vessel-conservatory.png' ); ?>" alt="<?php esc_attr_e( 'A violet well of starlight.', 'eleanor-vance' ); ?>" />
				</div>
				<span class="ev-realm-card__label"><?php esc_html_e( 'The Star Peaks', 'eleanor-vance' ); ?></span>
				<h3><?php esc_html_e( 'The High Astrarium', 'eleanor-vance' ); ?></h3>
				<p><?php esc_html_e( 'A stone observatory carved atop snow-crested crags where scholars track planetary alignments.', 'eleanor-vance' ); ?></p>
			</article>
		</div>

		<div class="ev-realm__familiars">
			<div class="ev-realm__subhead reveal-on-scroll">
				<h3><?php esc_html_e( 'Familiars of the path', 'eleanor-vance' ); ?></h3>
				<p><?php esc_html_e( 'Not every guide in the realm walks on two feet. These three keep the ways between the wood, the lake, and the starlit house.', 'eleanor-vance' ); ?></p>
			</div>
			<div class="ev-realm__grid">
				<article class="ev-card ev-realm-card ev-realm-card--familiar ev-realm-card--canopy reveal-on-scroll">
					<div class="ev-realm-stage ev-realm-stage--familiar">
						<img src="<?php echo esc_url( $art . '/familiar-bramble.png' ); ?>" alt="<?php esc_attr_e( 'Bramble, a patterned squirrel with a spiral tail.', 'eleanor-vance' ); ?>" />
					</div>
					<span class="ev-realm-card__label"><?php esc_html_e( 'Canopy familiar', 'eleanor-vance' ); ?></span>
					<h3>Bramble</h3>
				</article>
				<article class="ev-card ev-realm-card ev-realm-card--familiar ev-realm-card--silk reveal-on-scroll">
					<div class="ev-realm-stage ev-realm-stage--familiar">
						<img src="<?php echo esc_url( $art . '/familiar-silkwyn.png' ); ?>" alt="<?php esc_attr_e( 'Silkwyn, a spider in pink slippers on a golden thread.', 'eleanor-vance' ); ?>" />
					</div>
					<span class="ev-realm-card__label"><?php esc_html_e( 'Silk dancer', 'eleanor-vance' ); ?></span>
					<h3>Silkwyn</h3>
				</article>
				<article class="ev-card ev-realm-card ev-realm-card--familiar ev-realm-card--meadow reveal-on-scroll">
					<div class="ev-realm-stage ev-realm-stage--familiar">
						<img src="<?php echo esc_url( $art . '/familiar-solwick.png' ); ?>" alt="<?php esc_attr_e( 'Solwick, a winged hound striped like a honeybee.', 'eleanor-vance' ); ?>" />
					</div>
					<span class="ev-realm-card__label"><?php esc_html_e( 'Meadow ward', 'eleanor-vance' ); ?></span>
					<h3>Solwick</h3>
				</article>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
