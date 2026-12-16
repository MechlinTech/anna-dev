<?php
/**
 * Heading and text section: centred label, heading and paragraph.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args {
 *     @type array $section Section data (see ev_section_types()).
 *     @type bool  $h1      Whether this heading may be the page's H1.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s = isset( $args['section'] ) ? $args['section'] : array();
if ( empty( $s ) ) {
	return;
}

$tag     = ! empty( $args['h1'] ) ? 'h1' : 'h2';
$is_bridge = isset( $s['uid'] ) && 'company-bridge' === $s['uid'];
?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="<?php echo $is_bridge ? 'ev-cast-bridge' : 'w-full bg-[#faf6ee] dark:bg-[#1d1c16] border-b border-[#e6dfd1] dark:border-[#2b2a24] py-14 sm:py-16 lg:py-20'; ?> scroll-mt-20">
	<div class="<?php echo $is_bridge ? 'ev-cast-bridge__inner' : 'max-w-3xl mx-auto px-6 sm:px-8 text-center flex flex-col items-center'; ?> reveal-on-scroll">
		<?php if ( '' !== $s['label'] ) : ?>
			<div class="flex items-center justify-center gap-3 mb-5">
				<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
				<span class="text-[11px] sm:text-[12px] uppercase tracking-[0.22em] text-[#815600] dark:text-[#fec46b] font-bold"><?php echo esc_html( $s['label'] ); ?></span>
				<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
			</div>
		<?php endif; ?>
		<?php if ( '' !== $s['title'] ) : ?>
			<<?php echo esc_html( $tag ); ?> class="<?php echo $is_bridge ? 'ev-cast-bridge__title' : 'font-serif text-[40px] sm:text-[52px] lg:text-[64px] font-semibold text-[#14241c] dark:text-[#fdf9f1] leading-[1.05] tracking-tight'; ?>">
				<?php echo esc_html( $s['title'] ); ?>
			</<?php echo esc_html( $tag ); ?>>
		<?php endif; ?>
		<?php if ( '' !== $s['text'] ) : ?>
			<p class="mt-5 text-[16px] sm:text-[18px] lg:text-[20px] text-[#434844] dark:text-[#d4c4b2] leading-relaxed max-w-xl">
				<?php echo esc_html( $s['text'] ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>