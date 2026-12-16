<?php
/**
 * Hero section: headline, buttons and atmospheric background video.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args {
 *     @type array $section Section data (see ev_section_types()).
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s = isset( $args['section'] ) ? $args['section'] : array();
if ( empty( $s ) ) {
	return;
}

$bg_url    = ev_section_image( $s, 'bg_image' );
$video_url = '';
if ( ! empty( $s['bg_video'] ) || ! empty( $s['bg_video_id'] ) ) {
	$token_path = ev_theme_token_path( $s['bg_video'] );
	if ( empty( $s['bg_video_id'] ) && '' !== $token_path && ! file_exists( $token_path ) ) {
		$video_url = '';
	} else {
		$video_url = ev_media_url( $s['bg_video'], $s['bg_video_id'], '' );
	}
}
?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="ev-hero relative w-full overflow-hidden -mt-[5.75rem] md:-mt-[6.25rem] lg:-mt-[6.5rem] pt-32 sm:pt-36 lg:pt-40 pb-20 md:pb-28 lg:pb-32 bg-gradient-to-b from-[#f7f3eb] via-[#fdf9f1] to-[#fdf9f1] dark:from-[#14130e] dark:to-[#14130e] border-b border-[#e6dfd1] dark:border-[#2b2a24]">
	<div class="ev-hero-media absolute inset-0 pointer-events-none" aria-hidden="true">
		<?php if ( $bg_url ) : ?>
			<div class="ev-hero-fallback absolute inset-0 bg-cover bg-center scale-105" style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"></div>
		<?php endif; ?>
		<?php if ( $video_url ) : ?>
			<video
				class="ev-hero-video absolute inset-0 h-full w-full object-cover scale-105"
				data-hero-video
				muted
				loop
				playsinline
				preload="none"
				<?php echo $bg_url ? 'poster="' . esc_url( $bg_url ) . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inline. ?>
			>
				<source data-src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
			</video>
		<?php endif; ?>
		<div class="ev-hero-scrim absolute inset-0"></div>
	</div>
	<div class="relative z-10 max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="ev-hero__content flex flex-col items-center text-center gap-4 sm:gap-5 reveal-on-scroll is-visible lg:min-h-[520px] lg:justify-center max-w-3xl mx-auto">
			<?php if ( '' !== $s['headline'] || '' !== $s['highlight'] ) : ?>
				<h1 class="ev-hero__title font-serif italic text-[32px] sm:text-5xl lg:text-[56px] font-semibold tracking-tight max-w-[20ch] sm:max-w-none">
					<?php echo esc_html( $s['headline'] ); ?>
					<?php if ( '' !== $s['highlight'] ) : ?>
						<span class="ev-hero__highlight italic font-semibold"><?php echo esc_html( $s['highlight'] ); ?></span>
					<?php endif; ?>
				</h1>
			<?php endif; ?>

			<?php if ( '' !== $s['subtitle'] ) : ?>
				<p class="ev-hero__subtitle font-serif italic text-[16px] sm:text-[20px] lg:text-[22px] max-w-2xl leading-relaxed">
					<?php echo esc_html( $s['subtitle'] ); ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== $s['btn1_label'] || '' !== $s['btn2_label'] ) : ?>
				<div class="flex flex-wrap items-center justify-center gap-4 pt-2 sm:pt-3">
					<?php if ( '' !== $s['btn1_label'] ) : ?>
						<a class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#14241c] dark:bg-[#fcc269] text-[#fdf9f1] dark:text-[#14241c] text-[12px] uppercase tracking-wider font-semibold shadow-lg hover:bg-[#26382e] transition-all" href="<?php echo esc_url( ev_resolve_url( $s['btn1_url'] ) ); ?>">
							<span><?php echo esc_html( $s['btn1_label'] ); ?></span>
							<span class="material-symbols-outlined text-[18px]">east</span>
						</a>
					<?php endif; ?>
					<?php if ( '' !== $s['btn2_label'] ) : ?>
						<a class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/90 dark:bg-[#21201a] border border-[#e6dfd1] dark:border-[#36352f] text-[#14241c] dark:text-[#fdf9f1] text-[12px] uppercase tracking-wider font-semibold shadow-sm backdrop-blur-sm" href="<?php echo esc_url( ev_resolve_url( $s['btn2_url'] ) ); ?>">
							<span class="material-symbols-outlined text-[18px] text-[#815600] dark:text-[#fec46b]">menu_book</span>
							<span><?php echo esc_html( $s['btn2_label'] ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
