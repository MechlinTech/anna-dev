<?php
/**
 * About page - Eleanor Vance.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$author_img = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBxF66I-EjYidumcNMGr0hg_Ugt4xMywv5Q90JyyM0Wct1blM4MLezUNChHDMjJ5SuOY6vkSs5K6aoocsG5d_9-55im20CLyU4IkEjEhHbGFDMqULBVu-oe4S4eOy6686X000ExWRlFZmOzYyGMlln14TUQSxF3yE4E4Nb1KzqpEprop0LAv_pcunWgmadYOuf6X7Z9tGeR5P7RnV4UVtK6AfoAOi5JmW26DtWnGJs';
?>

<article class="ev-about">
	<div class="ev-about__inner">
		<header class="ev-about__hero reveal-on-scroll">
			<span class="ev-about__kicker"><?php esc_html_e( 'The Storyteller', 'eleanor-vance' ); ?></span>
			<h1><?php esc_html_e( 'About Eleanor Vance', 'eleanor-vance' ); ?></h1>
			<p class="ev-about__lede"><?php esc_html_e( 'Whimsical, atmospheric fantasy drawn from mist-covered woodlands, antique folklore, and the quiet magic of everyday wonder.', 'eleanor-vance' ); ?></p>
		</header>

		<div class="ev-about__layout">
			<figure class="ev-about__portrait reveal-on-scroll">
				<img src="<?php echo esc_url( $author_img ); ?>" alt="<?php esc_attr_e( 'Eleanor Vance', 'eleanor-vance' ); ?>" referrerpolicy="no-referrer" />
			</figure>

			<div class="ev-about__story reveal-on-scroll">
				<p><?php esc_html_e( 'Eleanor Vance writes from a highland studio where the windows look onto weather before they look onto a page. The Chronicles of Eldenmere began as lantern-notes: maps that would not stay still, names the greenwood remembered, and bells that rang under still water.', 'eleanor-vance' ); ?></p>
				<p><?php esc_html_e( 'She keeps the old habit of reading a chapter aloud before it is finished. If the room stays quiet, the sentence stays. If a line sounds like a path, it is copied into the book. Readers who arrive for plot often stay for the weather, the relics, and the people who carry them.', 'eleanor-vance' ); ?></p>
				<p><?php esc_html_e( 'The work is for anyone who still leaves a light in the window for the next adventure. Letters, seasonal lore, and the occasional unfinished paragraph travel out through the Forest Dispatch.', 'eleanor-vance' ); ?></p>
				<div class="ev-about__actions">
					<a class="ev-about__btn ev-about__btn--solid" href="<?php echo esc_url( ev_books_url() ); ?>">
						<?php esc_html_e( 'Explore the chronicles', 'eleanor-vance' ); ?>
					</a>
					<a class="ev-about__btn ev-about__btn--ghost" href="<?php echo esc_url( ev_contact_url() ); ?>">
						<?php esc_html_e( 'Write to Eleanor', 'eleanor-vance' ); ?>
					</a>
				</div>
			</div>
		</div>

		<section class="ev-about__facts" aria-label="<?php esc_attr_e( 'About the work', 'eleanor-vance' ); ?>">
			<article class="ev-about__fact reveal-on-scroll">
				<span><?php esc_html_e( 'The work', 'eleanor-vance' ); ?></span>
				<h2><?php esc_html_e( 'Folklore, written slowly', 'eleanor-vance' ); ?></h2>
				<p><?php esc_html_e( 'Woodland pacts, drowned bells, and starlit observatories, told at the pace of weather rather than spectacle.', 'eleanor-vance' ); ?></p>
			</article>
			<article class="ev-about__fact reveal-on-scroll">
				<span><?php esc_html_e( 'The studio', 'eleanor-vance' ); ?></span>
				<h2><?php esc_html_e( 'A highland window', 'eleanor-vance' ); ?></h2>
				<p><?php esc_html_e( 'Drafts are read aloud beside the glass. A sentence earns its place only when the room is willing to keep it.', 'eleanor-vance' ); ?></p>
			</article>
			<article class="ev-about__fact reveal-on-scroll">
				<span><?php esc_html_e( 'The series', 'eleanor-vance' ); ?></span>
				<h2><?php esc_html_e( 'Chronicles of Eldenmere', 'eleanor-vance' ); ?></h2>
				<p><?php esc_html_e( 'Three volumes, one living realm: The Whispering Oak, Bells of Silvermere, and The Starlit Conservatory.', 'eleanor-vance' ); ?></p>
			</article>
		</section>
	</div>
</article>

<?php
get_footer();
