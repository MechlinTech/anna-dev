<?php
/**
 * Contact page.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sent = isset( $_GET['sent'] ) ? sanitize_text_field( wp_unslash( $_GET['sent'] ) ) : '';
?>

<article class="ev-contact">
	<div class="ev-contact__inner">
		<header class="ev-contact__hero reveal-on-scroll">
			<span class="ev-about__kicker"><?php esc_html_e( 'Correspondence', 'eleanor-vance' ); ?></span>
			<h1><?php esc_html_e( 'Write to Eleanor', 'eleanor-vance' ); ?></h1>
			<p class="ev-about__lede"><?php esc_html_e( 'Questions about the books, speaking invitations, press, or a note from the trail. Every letter is read.', 'eleanor-vance' ); ?></p>
		</header>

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
				<p><?php esc_html_e( 'Letters about the chronicles, the forest dispatch, and invitations are welcome. A reply usually follows within a few days.', 'eleanor-vance' ); ?></p>
				<a class="ev-about__btn ev-about__btn--ghost" href="<?php echo esc_url( ev_books_url() ); ?>"><?php esc_html_e( 'Browse the books', 'eleanor-vance' ); ?></a>
			</aside>
		</div>
	</div>
</article>

<?php
get_footer();
