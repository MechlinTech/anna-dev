<?php
/**
 * Contact page — “Send a Little Wonder” layout matching the LOS mockup.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sent = isset( $_GET['sent'] ) ? sanitize_text_field( wp_unslash( $_GET['sent'] ) ) : '';

$gif_path = get_template_directory() . '/assets/images/bee_boxer_clear.gif';
$gif_url  = '';
if ( file_exists( $gif_path ) ) {
	$gif_url = get_template_directory_uri() . '/assets/images/bee_boxer_clear.gif?ver=' . (string) filemtime( $gif_path );
} elseif ( function_exists( 'ev_theme_gif_token' ) ) {
	$token   = ev_theme_gif_token( 'bee_boxer_clear' );
	$gif_url = $token ? ev_media_url( $token, 0, 'full' ) : '';
}
?>

<article class="ev-contact">
	<div class="ev-contact__inner">
		<header class="ev-contact__hero reveal-on-scroll">
			<h1 class="ev-contact__title"><?php esc_html_e( 'Send a Little Wonder', 'eleanor-vance' ); ?></h1>
			<p class="ev-contact__lede"><?php esc_html_e( 'Questions about the books, a message for David, or an invitation to share the adventure? We would love to hear from you.', 'eleanor-vance' ); ?></p>
		</header>

		<div class="ev-contact__stage">
			<aside class="ev-contact__mascot reveal-on-scroll" aria-label="<?php esc_attr_e( 'Solwick, messenger of the clearing', 'eleanor-vance' ); ?>">
				<?php if ( $gif_url ) : ?>
					<figure class="ev-contact__mascot-figure">
						<img
							class="ev-contact__mascot-gif"
							src="<?php echo esc_url( $gif_url ); ?>"
							alt="<?php esc_attr_e( 'Solwick, a winged boxer-hound striped like a honeybee', 'eleanor-vance' ); ?>"
							width="640"
							height="640"
							loading="eager"
							decoding="async"
						/>
					</figure>
				<?php endif; ?>
				<p class="ev-contact__mascot-lead"><?php esc_html_e( 'Your message starts here.', 'eleanor-vance' ); ?></p>
				<p class="ev-contact__mascot-note"><?php esc_html_e( 'For reader messages, book inquiries, and event invitations.', 'eleanor-vance' ); ?></p>
			</aside>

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
						<option value="<?php esc_attr_e( 'Reader message', 'eleanor-vance' ); ?>" selected><?php esc_html_e( 'Reader message', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Book inquiry', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Book inquiry', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Event invitation', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Event invitation', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Press', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Press', 'eleanor-vance' ); ?></option>
						<option value="<?php esc_attr_e( 'Other', 'eleanor-vance' ); ?>"><?php esc_html_e( 'Other', 'eleanor-vance' ); ?></option>
					</select>
				</label>
				<label class="ev-contact__field">
					<span><?php esc_html_e( 'Message', 'eleanor-vance' ); ?></span>
					<textarea name="message" required maxlength="5000" rows="8"></textarea>
				</label>

				<button type="submit" class="ev-contact__submit"><?php esc_html_e( 'Send Your Message', 'eleanor-vance' ); ?></button>
				<p id="ev-contact-status" class="ev-contact__status" role="status">
					<?php if ( '1' === $sent ) : ?>
						<?php esc_html_e( 'Your message is on its way — thank you for writing.', 'eleanor-vance' ); ?>
					<?php elseif ( '0' === $sent ) : ?>
						<?php esc_html_e( 'The message could not be sent just now. Please try again in a moment.', 'eleanor-vance' ); ?>
					<?php endif; ?>
				</p>
			</form>
		</div>
	</div>
</article>

<?php
get_footer();
