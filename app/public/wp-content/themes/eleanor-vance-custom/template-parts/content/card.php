<?php
/**
 * Reusable post card for index, archive, and search templates.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'story-card flex flex-col overflow-hidden' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="media-frame aspect-[16/10] bg-surface-container block" href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="flex flex-col flex-grow p-5 sm:p-6">
		<p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</p>
		<h2 class="font-headline-sm text-headline-sm text-primary mt-2">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<div class="font-body-sm text-body-sm text-on-surface-variant mt-3 mb-6 flex-grow">
			<?php the_excerpt(); ?>
		</div>
		<a class="btn btn-outline self-start" href="<?php the_permalink(); ?>">
			<span><?php esc_html_e( 'Read more', 'eleanor-vance-custom' ); ?></span>
		</a>
	</div>
</article>
