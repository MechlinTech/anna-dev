<?php
/**
 * Contact page — letter form with purposeful familiar messengers.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sent      = isset( $_GET['sent'] ) ? sanitize_text_field( wp_unslash( $_GET['sent'] ) ) : '';
$familiars = function_exists( 'ev_contact_familiars' ) ? ev_contact_familiars() : array();
?>

<article class="ev-contact">
	<div class="ev-contact__inner">
		<header class="ev-contact__hero reveal-on-scroll">
			<span class="ev-about__kicker"><?php esc_html_e( 'Correspondence', 'eleanor-vance' ); ?></span>
			<h1><?php esc_html_e( 'Write to Eleanor', 'eleanor-vance' ); ?></h1>
			<p class="ev-about__lede"><?php esc_html_e( 'Questions about the books, speaking invitations, press, or a note from the trail. Every letter is read — and three forest messengers keep the path open while you write.', 'eleanor-vance' ); ?></p>
		</header>

		<?php if ( $familiars ) : ?>
			<section class="ev-contact-familiars reveal-on-scroll" aria-label="<?php esc_attr_e( 'Messengers of the Highland Studio', 'eleanor-vance' ); ?>">
				<div class="ev-contact-familiars__intro">
					<p class="ev-contact-familiars__eyebrow"><?php esc_html_e( 'The Messengers', 'eleanor-vance' ); ?></p>
					<h2 class="ev-contact-familiars__title"><?php esc_html_e( 'Three companions for your letter.', 'eleanor-vance' ); ?></h2>
					<p class="ev-contact-familiars__lede"><?php esc_html_e( 'They are here for a reason: to help you begin, to carry what you send, and to point you toward the books while a reply is spun.', 'eleanor-vance' ); ?></p>
				</div>

				<ul class="ev-contact-familiars__grid">
					<?php foreach ( $familiars as $familiar ) : ?>
						<?php
						$token = function_exists( 'ev_theme_gif_token' ) ? ev_theme_gif_token( $familiar['file'] ) : '';
						$url   = $token ? ev_media_url( $token, 0, 'full' ) : '';
						if ( ! $url ) {
							continue;
						}
						?>
						<li class="ev-contact-familiar">
							<figure class="ev-contact-familiar__stage">
								<img
									src="<?php echo esc_url( $url ); ?>"
									alt="<?php echo esc_attr( $familiar['alt'] ); ?>"
									width="480"
									height="480"
									loading="lazy"
									decoding="async"
								/>
							</figure>
							<p class="ev-contact-familiar__role"><?php echo esc_html( $familiar['role'] ); ?></p>
							<h3 class="ev-contact-familiar__name"><?php echo esc_html( $familiar['name'] ); ?></h3>
							<p class="ev-contact-familiar__text"><?php echo esc_html( $familiar['text'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="ev-contact-familiars__actions">
					<a class="ev-about__btn ev-about__btn--solid" href="#ev-contact-form"><?php esc_html_e( 'Write your letter', 'eleanor-vance' ); ?></a>
					<a class="ev-about__btn ev-about__btn--ghost" href="<?php echo esc_url( ev_shop_url() ); ?>"><?php esc_html_e( 'Browse the Shop', 'eleanor-vance' ); ?></a>
				</div>
			</section>
		<?php endif; ?>

		<div class="ev-contact__layout">
			<form id="ev-contact-form" class="ev-contact__form reveal-on-scroll" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="ev_contact_submit" />
				<?php wp_nonce_field( 'ev_contact_nonce', 'nonce' ); ?>
				<p class="ev-contact__trap" aria-hidden="true">
					<label for="ev-company"><?php esc_html_e( 'Company', 'eleanor-vance' ); ?></label>
					<input id="ev-company" type="text" name="company" tabindex="-1" autocomplete="off" />
				</p>

				<label class="ev-contact__field">
					<span><?php esc_html_e( 'Name', 'eleanor-vance' ); ?></span>
					<input type="text" name="name" required maxlength="120" autocomplete="name" />
				</label>
				<label class="ev-contact__field">
					<span><?php esc_html_e( 'Email', 'eleanor-vance' ); ?></span>
					<input type="email" name="email" required maxlength="160" autocomplete="email" />
				</label>
				<label class="ev-contact__field">
					<span><?php esc_html_e( 'Topic', 'eleanor-vance' ); ?></span>
					<select name="topic">
						<option value="<?php esc_attr_e( 'Reader Letter', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Reader Letter', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Press', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Press', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Rights', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Rights', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Speaking', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Speaking', 'eleanor-vance' ); ?></option>
					</select>
				</label>
				<label class="ev-contact__field">
					<span><?php esc_html_e( 'Message', 'eleanor-vance' ); ?></span>
					<textarea name="message" required maxlength="5000" rows="7"></textarea>
				</label>

				<button type="submit" class="ev-about__btn ev-about__btn--solid"><?php esc_html_e( 'Send the letter', 'eleanor-vance' ); ?></button>
				<p id="ev-contact-status" class="ev-contact__status" role="status">
					<?php if ( '1' === $sent ) : ?>
						<?php esc_html_e( 'Your letter has been sealed and dispatched to the Highland Studio.', 'eleanor-vance' ); ?>
					<?php elseif ( '0' === $sent ) : ?>
						<?php esc_html_e( 'The letter could not be sent just now. Please try again in a moment.', 'eleanor-vance' ); ?>
					<?php endif; ?>
				</p>
			</form>

			<aside class="ev-contact__aside reveal-on-scroll">
				<h2><?php esc_html_e( 'The Highland Studio', 'eleanor-vance' ); ?></h2>
				<p><?php esc_html_e( 'Letters about the chronicles, the forest dispatch, and invitations are welcome. A reply usually follows within a few days — Silkwyn is already at the loom.', 'eleanor-vance' ); ?></p>
				<a class="ev-about__btn ev-about__btn--ghost" href="<?php echo esc_url( ev_shop_url() ); ?>"><?php esc_html_e( 'Browse the books', 'eleanor-vance' ); ?></a>
			</aside>
		</div>
	</div>
</article>

<?php
get_footer();
