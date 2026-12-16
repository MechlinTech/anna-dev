<?php
/**
 * Comments template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="evc-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="font-headline-sm text-headline-sm text-primary">
			<?php
			$evc_comment_count = get_comments_number();
			printf(
				/* translators: 1: comment count, 2: post title */
				esc_html( _nx( '%1$s note on “%2$s”', '%1$s notes on “%2$s”', $evc_comment_count, 'comments title', 'eleanor-vance-custom' ) ),
				esc_html( number_format_i18n( $evc_comment_count ) ),
				esc_html( get_the_title() )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="font-body-sm text-body-sm text-on-surface-variant">
			<?php esc_html_e( 'Comments are closed.', 'eleanor-vance-custom' ); ?>
		</p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
