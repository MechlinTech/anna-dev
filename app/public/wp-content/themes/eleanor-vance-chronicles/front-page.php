<?php
/**
 * Front Page Template — Chronicles of Eldenmere
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$books = ev_get_chronicles_books();

$hero_bg     = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCN81IA41OvzFccIFtuFCbAIcl1FMXDTCqnEpjK5g6jKmrFXCYNm1sBQ_7gCBFtRffWloty2b3MAu13XtM0DYdvax8zWX8cC0V9lKHE-xWWkEZWt00z49-NeytYuzqA8mPARqpsEIKlqwmD9tLHtb0sUnN5KsfGLkSzRYXhUbW_Q0NqJH74TQTs5yhgb8UjR7f7m2uNx8CMzU7EXCaiw_YDcVVxgV4fsSVTi8N2j9U';
$book_left   = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlJBDWAFKVpYMDSGf6UNKFJviM4b3u10LfURZ2YtgtGvRhFxNPuO-GV5T9po1NuZLjyO9DYSWRoRxxAFMx_iS7b0e4mPPjDfK4e48ZK3RtdFNEbFeHYHNFrN1mxpWg6IqcqcvqBUm3IBPGYVWNcVe7FWsehAmRYaPGRI8bfP0UHt21hA46d-6yX7-x1knUdVFfHXbAurCwnfkrmeX2aSsnWD4cT923dPOkxpLdsbk';
$book_center = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAb2pl5h4IIixzK2ZDRcqK-svIawGnIG2_aYD6FmfkE6IHMzUg-d2-CnfHHsjyPnw8mb_7irxoyjhsdhIl1G73WMkRcalrYlXpaSt1cE1vRfPWhY4sg-UOa3jHaJ-p2EtaI0PS3jvag57QVpB6q3YsQopMRYw3Q2v1CBqKoNrm54KjT_-ZefmEE_q8JAvoDzWNmQJGhcuEx8CWJi3sU7PDfcDuWQnxYcup1V-NSctw';
$book_right  = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCX1zwlNDMwCNG3ONnslF4jVx3-WLQ7-0BnZpb71bM84n4YXSpPJtuYXYNblFtjNavquLwsR8AzdzQGV49UG2e1ZhNAVSMSVpRU5fKEpwS3owDmTMceROZ3jQz6WzlZq39OxgmIyfBGAhmU9d_XyHqt4JS-wfDcye8aDGK94EjVYfDB3-Jgn9ox_MKeL31yVo86MwldtljzogL8JS-K2QN1Fb4piEseS6Xb0n_Qqgs';
$folio_img   = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBgUbfaiLkbg50Hu5aC3vTUoyopuHHrBo5cZMA8rVACMC6XXp1zHtg0ShY2bExCR1yhzNwgy6ZNhihWDvrX4_RHRy6CtfRx1WdZse54CUCn5VBKM4FULTVUL4hhptr_cwIfaS3710std0XikeIscFkgddVpeGUNL-VmnlnslD_JLNrAsVz2p8dUrNq2cqTIBH7gw7394rOze2tGIryRJb0LypfgDNcQLdfIIOGPSRo';
$realm_bg    = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBfo-yWRv4oyAx6W5F3LyXrn4zmrsGikjcOR1ulYeo8Q9HPtB2anya1xwzeOgKF2KKVxH1KVeebgfVu3MjIkEOmjYyQr9ZKAb3x4t4DUr-n0JTit24-OupCV1d1VVwXQZHMTU6DDd7r5jieglWBQjxPVvSEM_ILS84AjBRySFn7gZEjOjbYR9K6q8PINqSFuGBYgFBmxvprR1mocnVOk0dTctZ4G9ZcKTB7I6oamZU';
$author_img  = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBxF66I-EjYidumcNMGr0hg_Ugt4xMywv5Q90JyyM0Wct1blM4MLezUNChHDMjJ5SuOY6vkSs5K6aoocsG5d_9-55im20CLyU4IkEjEhHbGFDMqULBVu-oe4S4eOy6686X000ExWRlFZmOzYyGMlln14TUQSxF3yE4E4Nb1KzqpEprop0LAv_pcunWgmadYOuf6X7Z9tGeR5P7RnV4UVtK6AfoAOi5JmW26DtWnGJs';

$characters = array(
	array(
		'name' => 'Mira Quill',
		'role' => 'The Cartographer',
		'bio'  => 'A quiet keeper of forgotten trails who can hear the ink whisper when a map is drawn under starlight.',
		'img'  => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB3MTLRN64J8HCSLXq38WeydXzjwSfwSo_X2KMDYsitBBuJOFt9ns1ZbHUCtXRiLuWmGXiwhCmQFdNaqUG-yFMaYNiWGd9Ff7AkXOZIsc0motkMxBwPZdBjkvPvUKAyPRrzCbSNE1HpTb-5VmFt_ycmyS-i6q4J6xoH0hbqjpKRR3Um5bzByi7Row_RlroZtRHwkT7KBkOtkqCBpI_5CQ-rMiJ4_2dSwFL2-vQ00C4',
	),
	array(
		'name' => 'Thornwick',
		'role' => 'Warden of the Oaks',
		'bio'  => 'Sworn to protect the ancient roots of the realm, she remembers every promise spoken beneath the canopy.',
		'img'  => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCEfqRbVnPXkj1Hd_GFtMkjCVvhbameBMxGp1UUwKf-DjWgtuH7XC5yQaOTMhgNeymL8MnX8VFFCv0D66mZNjth61F5c92LbSBOx09fVhAf0iI7qeOFcAKFsIHBd60hqsJvcnCMY0Yj1E1CEhOA2FehZZHqFma5443PIbWZORvQQ2RlvM0bQ5UwQ4h787a_Er-3VfPS9oVDwNOpdMZeGMZVDvnIw_sAoMSNlxQ6Jgs',
	),
	array(
		'name' => 'Lumen Vale',
		'role' => 'The Starlight Alchemist',
		'bio'  => 'An inventive tinkerer whose pocket-sized lanterns trap fleeting memories and warm the coldest nights.',
		'img'  => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD-n5DyKFI6gvoz3AnYDywzPVeq_1e1tLs1xQcObsU2FoYkNdruJT3DKxrFEzWgNCoRUZOS3dO3DJmPwwqiOqwIgafYbugbinSzwxy-V59yi3k7paXVMXXEaQTc9-y7o5oZtIVNGjLdkg6QkeF2nhNUap_EdkJhxvBBERz3NMEfUNs6jpnkEvuY96s1GpZVsPqSBqbDpK7i3cgDU-gB5nrHMZqahx7hSCBa7bRPYuQ',
	),
	array(
		'name' => 'Nyx',
		'role' => 'The Silent Sentinel',
		'bio'  => 'A watcher of the twilight borders who speaks only in riddles, yet never fails those in genuine need.',
		'img'  => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAZbmx8wITaFjbqbsap8nrcMxHCEcxonYy46GyB3V-E_zv2P6IIeWqXsPELLg7_2iRFLqzae5sufCvdOgDXYhFwYpTRgZEdufaSIXAOX_N3Fx6iRMuzjdMEUK-glJILTfoA-THpPNwp-JqFrjKd2xTcnS-7IpkLOJGvjL4tZJEJNaApKoGAC_L9OtKcAmSZ6TkJLry5OZmIa4G5JrAxTF8xGB9QMPK1wMzbAQI5kt0',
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
				<div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#f1ede6] dark:bg-[#21201a] border border-[#dcd6c8] dark:border-[#3a4a41] shadow-sm">
					<span class="material-symbols-outlined material-symbols-filled text-[#815600] dark:text-[#fec46b] text-[15px]">auto_awesome</span>
					<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold">
						<?php esc_html_e( 'New York Times & Sunday Times Bestseller', 'eleanor-vance' ); ?>
					</span>
				</div>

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
					<a class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] text-[#14241c] dark:text-[#fdf9f1] text-[12px] uppercase tracking-wider font-semibold shadow-sm" href="#the-storyteller">
						<span class="material-symbols-outlined text-[18px] text-[#815600] dark:text-[#fec46b]">menu_book</span>
						<span><?php esc_html_e( 'Meet The Storyteller', 'eleanor-vance' ); ?></span>
					</a>
				</div>
			</div>

			<div class="lg:col-span-5 relative flex justify-center items-center mt-8 lg:mt-0 reveal-on-scroll">
				<div class="relative w-full max-w-[420px] aspect-[4/5] flex items-center justify-center">
					<div class="ev-hero-book ev-book-left absolute left-0 bottom-6 w-44 sm:w-52 aspect-[2/3] rounded-xl overflow-hidden shadow-2xl border border-[#e6dfd1]/80 bg-[#f7f3eb]">
						<img class="w-full h-full object-cover" src="<?php echo esc_url( $book_left ); ?>" alt="<?php esc_attr_e( 'The Whispering Oak Volume I', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
					</div>
					<div class="ev-hero-book ev-book-center relative z-20 w-52 sm:w-60 aspect-[2/3] rounded-xl overflow-hidden shadow-2xl border-2 border-[#d9a04a] bg-white">
						<img class="w-full h-full object-cover" src="<?php echo esc_url( $book_center ); ?>" alt="<?php esc_attr_e( 'The Whispering Oak Collector Edition', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
					</div>
					<div class="ev-hero-book ev-book-right absolute right-0 top-8 w-40 sm:w-48 aspect-[2/3] rounded-xl overflow-hidden shadow-2xl border border-[#e6dfd1]/80 bg-[#f7f3eb]">
						<img class="w-full h-full object-cover" src="<?php echo esc_url( $book_right ); ?>" alt="<?php esc_attr_e( 'Starward Compass Audio & Ebook', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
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
						<?php esc_html_e( '“These stories are for readers who still believe in the rustle of enchanted leaves — and the warmth of a tale told by the fire.”', 'eleanor-vance' ); ?>
					</p>
					<footer class="mt-2 text-[11px] text-[#737874] dark:text-[#9c8f7e] uppercase tracking-widest">
						<?php esc_html_e( '— Eleanor Vance, Author’s Note', 'eleanor-vance' ); ?>
					</footer>
				</blockquote>
			</div>
			<div class="lg:col-span-6 reveal-on-scroll">
				<div class="group relative rounded-2xl overflow-hidden shadow-xl border border-[#e6dfd1] dark:border-[#36352f]">
					<img class="w-full h-auto object-cover" src="<?php echo esc_url( $folio_img ); ?>" alt="<?php esc_attr_e( 'The Elderwood Folio', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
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

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php foreach ( $books as $book ) : ?>
				<article class="ev-card group flex flex-col rounded-2xl bg-white dark:bg-[#1d1c16] border border-[#e6dfd1] dark:border-[#36352f] overflow-hidden shadow-md reveal-on-scroll">
					<div class="relative w-full aspect-[3/4] overflow-hidden bg-[#f7f3eb]">
						<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url( $book['cover_url'] ); ?>" alt="<?php echo esc_attr( $book['title'] ); ?>" referrerpolicy="no-referrer" />
						<div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 dark:bg-[#14130e]/85 text-[11px] font-bold tracking-wider text-[#815600] dark:text-[#fec46b]">
							<?php echo esc_html( $book['volume'] ); ?>
						</div>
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
									data-title="<?php echo esc_attr( $book['title'] ); ?>"
									data-chapter="<?php echo esc_attr( $book['chapter_title'] ); ?>"
									data-excerpt="<?php echo esc_attr( $book['excerpt'] ); ?>"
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
<section id="the-realm" class="relative w-full py-24 lg:py-28 overflow-hidden bg-[#14241c] text-[#fdf9f1]">
	<div class="absolute inset-0 bg-cover bg-center pointer-events-none opacity-40 mix-blend-luminosity scale-105" style="background-image: url('<?php echo esc_url( $realm_bg ); ?>');"></div>
	<div class="relative z-10 max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="max-w-2xl mb-16 reveal-on-scroll">
			<span class="text-[11px] uppercase tracking-widest text-[#fcc269] font-bold"><?php esc_html_e( 'The Realm', 'eleanor-vance' ); ?></span>
			<h2 class="font-serif text-[36px] lg:text-[40px] font-semibold text-white mt-2">
				<?php esc_html_e( 'Elderwood, Silvermere, and the paths between', 'eleanor-vance' ); ?>
			</h2>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			<div class="ev-card reveal-on-scroll p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
				<span class="text-[11px] uppercase tracking-wider text-[#fcc269] font-bold"><?php esc_html_e( 'Canopy Region', 'eleanor-vance' ); ?></span>
				<h3 class="font-serif text-[22px] font-bold text-white mt-1 mb-2"><?php esc_html_e( 'The Whispering Canopy', 'eleanor-vance' ); ?></h3>
				<p class="text-[13px] text-[#d8e6dc]"><?php esc_html_e( 'Ancient oak boughs wide as carriage roads where dryads store memories inside amber spheres.', 'eleanor-vance' ); ?></p>
			</div>
			<div class="ev-card reveal-on-scroll p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
				<span class="text-[11px] uppercase tracking-wider text-[#d4e7da] font-bold"><?php esc_html_e( 'The Sunken Spire', 'eleanor-vance' ); ?></span>
				<h3 class="font-serif text-[22px] font-bold text-white mt-1 mb-2"><?php esc_html_e( 'Silvermere Depths', 'eleanor-vance' ); ?></h3>
				<p class="text-[13px] text-[#d8e6dc]"><?php esc_html_e( 'A mirror-still mountain lake guarding drowned bronze bell-towers from the first age.', 'eleanor-vance' ); ?></p>
			</div>
			<div class="ev-card reveal-on-scroll p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
				<span class="text-[11px] uppercase tracking-wider text-[#fcc269] font-bold"><?php esc_html_e( 'The Star Peaks', 'eleanor-vance' ); ?></span>
				<h3 class="font-serif text-[22px] font-bold text-white mt-1 mb-2"><?php esc_html_e( 'The High Astrarium', 'eleanor-vance' ); ?></h3>
				<p class="text-[13px] text-[#d8e6dc]"><?php esc_html_e( 'A stone observatory carved atop snow-crested crags where scholars track planetary alignments.', 'eleanor-vance' ); ?></p>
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
				<div class="ev-card group relative aspect-[3/4.6] rounded-2xl overflow-hidden bg-white dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] shadow-md reveal-on-scroll">
					<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url( $char['img'] ); ?>" alt="<?php echo esc_attr( $char['name'] ); ?>" referrerpolicy="no-referrer" />
					<div class="absolute inset-0 bg-gradient-to-t from-[#14241c] via-[#14241c]/50 to-transparent"></div>
					<div class="ev-card-copy absolute bottom-0 left-0 right-0 p-5 text-left">
						<span class="text-[11px] uppercase tracking-widest text-[#fec46b] font-bold"><?php echo esc_html( $char['role'] ); ?></span>
						<h3 class="font-serif text-[22px] font-bold text-white mt-0.5"><?php echo esc_html( $char['name'] ); ?></h3>
						<p class="text-[13px] text-[#d8e6dc] mt-2 line-clamp-3"><?php echo esc_html( $char['bio'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SECTION 6: THE STORYTELLER -->
<section id="the-storyteller" class="relative w-full py-24 lg:py-28 bg-[#fdf9f1] dark:bg-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<div class="lg:col-span-5 flex justify-center reveal-on-scroll">
				<div class="group relative w-full max-w-[420px] aspect-[4/5] rounded-3xl overflow-hidden shadow-xl border border-[#e6dfd1] dark:border-[#36352f]">
					<img class="w-full h-full object-cover" src="<?php echo esc_url( $author_img ); ?>" alt="<?php esc_attr_e( 'Eleanor Vance', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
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

<!-- EXCERPT READER MODAL -->
<div id="ev-book-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-[#14241c]/70 backdrop-blur-sm" role="dialog" aria-modal="true" aria-hidden="true">
	<div class="ev-modal-panel relative w-full max-w-2xl rounded-3xl bg-[#fdf9f1] dark:bg-[#1d1c16] border border-[#e6dfd1] dark:border-[#36352f] p-8 shadow-2xl">
		<button type="button" id="ev-modal-close" aria-label="<?php esc_attr_e( 'Close modal', 'eleanor-vance' ); ?>" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-[#f1ede6] dark:bg-[#2a2922] flex items-center justify-center cursor-pointer">
			<span class="material-symbols-outlined">close</span>
		</button>
		<h3 id="ev-modal-book-title" class="font-serif text-3xl font-bold text-[#14241c] dark:text-[#fdf9f1] pr-12"></h3>
		<p id="ev-modal-chapter" class="text-xs uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold mt-2"></p>
		<p id="ev-modal-excerpt" class="mt-4 text-[16px] leading-relaxed text-[#434844] dark:text-[#d4c4b2]"></p>
	</div>
</div>

<?php
get_footer();
