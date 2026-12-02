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

$characters = array(
	array(
		'id'         => 'mira-quill',
		'name'       => 'Mira Quill',
		'role'       => 'The Cartographer',
		'quote'      => 'A map drawn under starlight never stays still. The ink remembers the road before I do.',
		'bio'        => 'A keeper of unfinished trails, pencil never far from her hand. She hears the ink whisper when a map is drawn under starlight, and follows it past the edge of every honest survey.',
		'homeland'   => 'Oakhaven, the Western Ridges',
		'relic'      => 'Crescent-leaf brass key',
		'appearance' => 'Book I · The Whispering Oak',
		'img'        => $art . '/mira-quill.jpg',
	),
	array(
		'id'         => 'thornwick',
		'name'       => 'Thornwick',
		'role'       => 'Elder of the Greenwood',
		'quote'      => 'Oaks do not hurry, little surveyor. Yet their roots outlast every crown of iron.',
		'bio'        => 'Eldest voice of the canopy, Thornwick remembers every promise spoken beneath the oaks. The greenwood still answers when she says a name, and a path that was lost by dusk is waiting again by morning.',
		'homeland'   => 'The Whispering Canopy, Elderwood',
		'relic'      => 'Oak-bough promise brooch',
		'appearance' => 'Book I · The Whispering Oak',
		'img'        => $art . '/thornwick.jpg',
	),
	array(
		'id'         => 'elowen-page',
		'name'       => 'Elowen Page',
		'role'       => 'The Chronicler',
		'quote'      => 'A page will speak when it is ready. Until then, I keep it close enough to hear.',
		'bio'        => 'She carries the realm’s written memory against her chest, quill tucked in her hair, and waits until a page is ready to speak. Nothing in the chronicles is copied down before its hour.',
		'homeland'   => 'The High Astrarium',
		'relic'      => 'Closed chronicle and violet quill',
		'appearance' => 'Book III · The Starlit Conservatory',
		'img'        => $art . '/elowen-page.jpg',
	),
	array(
		'id'         => 'lumen-vale',
		'name'       => 'Lumen Vale',
		'role'       => 'Star-Crowned',
		'quote'      => 'The light did not ask permission. It simply chose a place to rest.',
		'bio'        => 'A bright heart of the Starlit Conservatory, she wears its little star-crown as if the winter sky had set it there itself. Where her lantern goes, the fog remembers the color of honey.',
		'homeland'   => 'The Starlit Conservatory',
		'relic'      => 'Little star-crown',
		'appearance' => 'Book II · Bells of Silvermere',
		'img'        => $art . '/lumen-vale.jpg',
	),
);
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
					<div class="ev-hero-book ev-book-left">
						<img src="<?php echo esc_url( $book_left ); ?>" alt="<?php esc_attr_e( 'A writing desk in the Elderwood studio', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
					</div>
					<div class="ev-hero-book ev-book-right">
						<img src="<?php echo esc_url( $book_right ); ?>" alt="<?php esc_attr_e( 'The chronicles open beside a reading lamp', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
					</div>
					<div class="ev-hero-book ev-book-center">
						<img src="<?php echo esc_url( $books[0]['cover_url'] ); ?>" alt="<?php esc_attr_e( 'The Whispering Oak', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 2: PROLOGUE -->
<section class="relative w-full py-24 lg:py-28 bg-[#faf6ee] dark:bg-[#1d1c16] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<div class="lg:col-span-6 flex flex-col items-start gap-4 reveal-on-scroll">
				<div class="flex items-center gap-3">
					<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
					<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php esc_html_e( 'Prologue', 'eleanor-vance' ); ?></span>
				</div>
				<h2 class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1] leading-tight">
					<?php esc_html_e( 'A doorway between maps and myth', 'eleanor-vance' ); ?>
				</h2>
				<p class="text-[18px] text-[#434844] dark:text-[#d4c4b2] leading-relaxed">
					<span class="float-left text-5xl font-serif leading-[0.8] pr-3 pt-1 text-[#14241c] dark:text-[#fec46b] font-bold">C</span><?php esc_html_e( 'ross the edge of the ordinary map into a realm woven from folklore, woodland secrets, and quiet, enduring magic. Every chapter opens onto lantern-lit clearings, forgotten alliances, and quiet heroes who discover steadfast bravery in unexpected places.', 'eleanor-vance' ); ?>
				</p>
				<blockquote class="px-6 py-4 my-2 bg-[#f1ede6] dark:bg-[#21201a] border border-[#dcd6c8] dark:border-[#36352f] rounded-xl w-full">
					<p class="font-serif text-[19px] italic text-[#14241c] dark:text-[#fec46b]">
						<?php esc_html_e( '“These stories are for readers who still believe in the rustle of enchanted leaves - and the warmth of a tale told by the fire.”', 'eleanor-vance' ); ?>
					</p>
					<footer class="mt-2 text-[11px] text-[#737874] dark:text-[#9c8f7e] uppercase tracking-widest">
						<?php esc_html_e( '- Eleanor Vance, Author’s Note', 'eleanor-vance' ); ?>
					</footer>
				</blockquote>
			</div>
			<div class="lg:col-span-6 reveal-on-scroll">
				<div class="group relative rounded-2xl overflow-hidden shadow-xl border border-[#e6dfd1] dark:border-[#36352f]">
					<img class="w-full h-auto object-cover" src="<?php echo esc_url( $folio_img ); ?>" alt="<?php esc_attr_e( 'The company of Elderwood gathered in the timber hall.', 'eleanor-vance' ); ?>" />
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 3: THE CHRONICLES -->
<section id="the-chronicles" class="relative w-full py-24 lg:py-28 bg-[#fdf9f1] dark:bg-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-16 reveal-on-scroll">
			<div>
				<div class="flex items-center gap-3 mb-2">
					<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
					<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php esc_html_e( 'The Chronicles', 'eleanor-vance' ); ?></span>
				</div>
				<h2 class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1]">
					<?php esc_html_e( 'Three volumes. One living realm.', 'eleanor-vance' ); ?>
				</h2>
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
							<div class="flex items-center justify-between">
								<button
									type="button"
									class="ev-open-book-btn inline-flex items-center gap-1 text-[12px] font-bold text-[#815600] dark:text-[#fec46b] cursor-pointer"
									data-book-id="<?php echo esc_attr( $book['id'] ); ?>"
									data-open-tab="chapter"
								>
									<span><?php esc_html_e( 'Read Excerpt', 'eleanor-vance' ); ?></span>
									<span class="material-symbols-outlined text-[18px]">east</span>
								</button>
								<span class="text-[11px] text-[#737874] dark:text-[#9c8f7e]"><?php echo esc_html( $book['price'] ); ?></span>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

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

<!-- SECTION 5: DRAMATIS PERSONAE -->
<section id="dramatis-personae" class="relative w-full py-24 lg:py-28 bg-[#faf6ee] dark:bg-[#1d1c16] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="max-w-2xl mb-16 reveal-on-scroll">
			<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php esc_html_e( 'Dramatis Personae', 'eleanor-vance' ); ?></span>
			<h2 class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1] mt-2">
				<?php esc_html_e( 'The hearts that carry the legend', 'eleanor-vance' ); ?>
			</h2>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
			<?php foreach ( $characters as $char ) : ?>
				<article class="ev-card ev-character-card group relative aspect-[3/4.6] rounded-2xl overflow-hidden bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] shadow-md reveal-on-scroll" data-character-id="<?php echo esc_attr( $char['id'] ); ?>" tabindex="0" role="button" aria-label="<?php echo esc_attr( sprintf( __( 'Open %s', 'eleanor-vance' ), $char['name'] ) ); ?>">
					<img class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" style="object-position:center 12%;" src="<?php echo esc_url( $char['img'] ); ?>" alt="" />
					<div class="absolute inset-0 bg-gradient-to-t from-[#14241c] via-[#14241c]/50 to-transparent"></div>
					<div class="ev-card-copy absolute bottom-0 left-0 right-0 p-5 text-left">
						<span class="text-[11px] uppercase tracking-widest text-[#fec46b] font-bold"><?php echo esc_html( $char['role'] ); ?></span>
						<h3 class="font-serif text-[22px] font-bold text-white mt-0.5"><?php echo esc_html( $char['name'] ); ?></h3>
						<p class="text-[13px] text-[#d8e6dc] mt-2 line-clamp-3"><?php echo esc_html( $char['bio'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SECTION 6: THE STORYTELLER -->
<section id="storyteller-preview" class="relative w-full py-24 lg:py-28 bg-[#fdf9f1] dark:bg-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<div class="lg:col-span-5 flex justify-center reveal-on-scroll">
				<div class="group relative w-full max-w-[420px] aspect-[4/5] rounded-3xl overflow-hidden shadow-xl border border-[#e6dfd1] dark:border-[#36352f]">
					<img class="w-full h-full object-cover" style="object-position:center 22%;" src="<?php echo esc_url( $author_img ); ?>" alt="<?php esc_attr_e( 'Eleanor Vance', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
				</div>
			</div>
			<div class="lg:col-span-7 flex flex-col items-start gap-4 reveal-on-scroll">
				<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold"><?php esc_html_e( 'The Storyteller', 'eleanor-vance' ); ?></span>
				<h2 class="font-serif text-[36px] lg:text-[40px] font-semibold text-[#14241c] dark:text-[#fdf9f1]">
					<?php esc_html_e( 'About Eleanor Vance', 'eleanor-vance' ); ?>
				</h2>
				<p class="text-[18px] text-[#434844] dark:text-[#d4c4b2] leading-relaxed">
					<?php esc_html_e( 'Eleanor Vance writes whimsical, atmospheric fantasy inspired by mist-covered woodlands, antique folklore, and the quiet magic of everyday wonder.', 'eleanor-vance' ); ?>
				</p>
				<a class="inline-flex items-center gap-2 mt-2 px-7 py-3.5 rounded-full bg-[#14241c] dark:bg-[#fcc269] text-[#fdf9f1] dark:text-[#14241c] text-[12px] uppercase tracking-wider font-semibold" href="<?php echo esc_url( ev_about_url() ); ?>">
					<span><?php esc_html_e( 'Read her story', 'eleanor-vance' ); ?></span>
					<span class="material-symbols-outlined text-[18px]">east</span>
				</a>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 7: THE FOREST DISPATCH -->
<section id="dispatch" class="relative w-full py-24 lg:py-28 bg-[#faf6ee] dark:bg-[#14130e] overflow-hidden">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="ev-card reveal-on-scroll relative w-full rounded-3xl bg-white dark:bg-[#1d1c16] border border-[#e6dfd1] dark:border-[#36352f] p-8 sm:p-12 lg:p-16 shadow-xl text-center">
			<h2 class="font-serif text-[36px] font-semibold text-[#14241c] dark:text-[#fdf9f1]">
				<?php esc_html_e( 'Letters from the Realm', 'eleanor-vance' ); ?>
			</h2>
			<p class="text-[18px] text-[#434844] dark:text-[#d4c4b2] mt-2">
				<?php esc_html_e( 'Unpublished chapter fragments, seasonal lore notes, and release dispatches.', 'eleanor-vance' ); ?>
			</p>
			<form id="ev-dispatch-form" class="w-full max-w-lg mx-auto mt-6 flex flex-col sm:flex-row items-center gap-2 sm:bg-[#f7f3eb] dark:sm:bg-[#2b2a24] sm:p-1.5 sm:rounded-full border border-[#e6dfd1] dark:border-[#36352f]">
				<input type="email" name="email" required placeholder="<?php esc_attr_e( 'Enter your email parchment...', 'eleanor-vance' ); ?>" class="w-full px-5 py-3 rounded-full bg-transparent text-[#14241c] dark:text-[#fdf9f1] focus:outline-none" />
				<button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-full bg-[#815600] dark:bg-[#fec46b] text-white dark:text-[#14241c] text-[12px] uppercase tracking-wider font-bold cursor-pointer">
					<?php esc_html_e( 'Subscribe', 'eleanor-vance' ); ?>
				</button>
			</form>
			<div id="ev-dispatch-status" class="mt-4 text-sm font-semibold text-[#815600] dark:text-[#fec46b]" role="status"></div>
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
									__( 'Reserve %1$s · %2$s', 'eleanor-vance' ),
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

<!-- CHARACTER DIALOG -->
<div id="ev-cast-modal" class="ev-cast-dialog" aria-hidden="true">
	<div class="ev-cast-dialog__backdrop" data-close-cast></div>
	<div class="ev-cast-dialog__panel" role="dialog" aria-modal="true" aria-labelledby="mira-quill-cast-title">
		<button type="button" id="ev-cast-close" class="ev-cast-dialog__close" aria-label="<?php esc_attr_e( 'Close dialog', 'eleanor-vance' ); ?>">
			<span class="material-symbols-outlined" aria-hidden="true">close</span>
		</button>
		<div class="ev-cast-dialog__sheets">
			<?php foreach ( $characters as $char ) : ?>
				<article class="ev-cast-sheet" data-cast-sheet="<?php echo esc_attr( $char['id'] ); ?>" hidden>
					<img class="ev-cast-portrait" src="<?php echo esc_url( $char['img'] ); ?>" alt="<?php echo esc_attr( $char['name'] ); ?>" />
					<div class="ev-cast-copy">
						<p class="ev-cast-role"><?php echo esc_html( $char['role'] ); ?></p>
						<h2 class="ev-cast-name" id="<?php echo esc_attr( $char['id'] . '-cast-title' ); ?>"><?php echo esc_html( $char['name'] ); ?></h2>
						<p class="ev-cast-quote"><?php echo esc_html( '“' . $char['quote'] . '”' ); ?></p>
						<p class="ev-cast-bio"><?php echo esc_html( $char['bio'] ); ?></p>
						<dl class="ev-cast-facts">
							<div class="ev-cast-fact">
								<dt><?php esc_html_e( 'Homeland', 'eleanor-vance' ); ?></dt>
								<dd><?php echo esc_html( $char['homeland'] ); ?></dd>
							</div>
							<div class="ev-cast-fact">
								<dt><?php esc_html_e( 'Signature Relic', 'eleanor-vance' ); ?></dt>
								<dd><?php echo esc_html( $char['relic'] ); ?></dd>
							</div>
							<div class="ev-cast-fact">
								<dt><?php esc_html_e( 'First Appearance', 'eleanor-vance' ); ?></dt>
								<dd><?php echo esc_html( $char['appearance'] ); ?></dd>
							</div>
						</dl>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="ev-cast-switch">
			<span class="ev-cast-switch__label"><?php esc_html_e( 'Switch character:', 'eleanor-vance' ); ?></span>
			<div class="ev-cast-switch__pills" role="group" aria-label="<?php esc_attr_e( 'Switch character', 'eleanor-vance' ); ?>">
				<?php foreach ( $characters as $char ) : ?>
					<button type="button" class="ev-cast-pill" data-cast-id="<?php echo esc_attr( $char['id'] ); ?>"><?php echo esc_html( $char['name'] ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
