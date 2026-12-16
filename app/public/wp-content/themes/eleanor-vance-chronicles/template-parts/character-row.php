<?php
/**
 * Character profile row: portrait on one side, story on the other.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args {
 *     @type array $section Section data (see ev_section_types()).
 *     @type int   $row     Position among the row-style sections, used to alternate sides.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s = isset( $args['section'] ) ? $args['section'] : array();
if ( empty( $s ) ) {
	return;
}

$row        = isset( $args['row'] ) ? (int) $args['row'] : 0;
$image_left = ev_section_image_left( $s, $row );
$image_url  = ev_section_image( $s, 'image' );
if ( ! $image_url && ! empty( $s['image'] ) ) {
	$image_url = ev_media_url( $s['image'], isset( $s['image_id'] ) ? $s['image_id'] : 0, 'full' );
}
if ( $image_url && ! empty( $s['image'] ) && 0 === strpos( (string) $s['image'], 'theme:' ) ) {
	$path = function_exists( 'ev_theme_token_path' ) ? ev_theme_token_path( $s['image'] ) : '';
	if ( $path && file_exists( $path ) ) {
		$image_url = add_query_arg( 'ver', (string) filemtime( $path ), $image_url );
	}
}
$facts = ev_parse_details( $s['details'] );
$alt   = '' !== $s['image_alt'] ? $s['image_alt'] : trim( $s['name'] . ', ' . $s['role'], ', ' );
$look  = ( isset( $s['look'] ) && 'los' === $s['look'] ) ? 'los' : 'classic';

$traits = '';
foreach ( $facts as $fact ) {
	if ( isset( $fact['label'] ) && 'Traits' === $fact['label'] ) {
		$traits = $fact['value'];
		break;
	}
}
if ( '' === $traits && $facts && empty( $facts[0]['label'] ) ) {
	$traits = $facts[0]['value'];
}

if ( 'los' === $look ) :
	$side = $image_left ? 'ev-cast-row--image-left' : 'ev-cast-row--image-right';
	$hero = ! empty( $s['featured'] ) || ( isset( $s['uid'] ) && 'barre' === $s['uid'] );
	?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="ev-cast-row <?php echo esc_attr( $side ); ?><?php echo $hero ? ' ev-cast-row--hero' : ''; ?> scroll-mt-20">
	<div class="ev-cast-row__inner">
		<div class="ev-cast-row__grid">
			<div class="ev-cast-row__copy reveal-on-scroll">
				<?php if ( '' !== $s['role'] ) : ?>
					<p class="ev-cast-row__eyebrow"><?php echo esc_html( $s['role'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $s['name'] ) : ?>
					<h2 class="ev-cast-row__name"><?php echo esc_html( $s['name'] ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $s['quote'] ) : ?>
					<p class="ev-cast-row__subtitle"><?php echo esc_html( $s['quote'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $s['bio'] ) : ?>
					<p class="ev-cast-row__bio"><?php echo esc_html( $s['bio'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $traits ) : ?>
					<p class="ev-cast-row__traits<?php echo $hero ? ' ev-cast-row__traits--open' : ''; ?>"><?php echo esc_html( $traits ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( $image_url ) : ?>
				<div class="ev-cast-row__media reveal-on-scroll">
					<figure class="ev-cast-row__figure">
						<img
							src="<?php echo esc_url( $image_url ); ?>"
							alt="<?php echo esc_attr( $alt ); ?>"
							loading="lazy"
							decoding="async"
						/>
					</figure>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
	<?php
	return;
endif;

$text_cols = $image_url ? 'lg:col-span-7' : 'lg:col-span-10 lg:col-start-2';
?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="ev-character ev-character--image-<?php echo $image_left ? 'left' : 'right'; ?> relative w-full py-16 sm:py-20 lg:py-28 bg-[#faf6ee] dark:bg-[#1d1c16] border-b border-[#e6dfd1] dark:border-[#2b2a24] scroll-mt-20">
	<div class="max-w-[1280px] mx-auto px-6 sm:px-8 lg:px-12">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 md:gap-12 lg:gap-16 items-center">
			<div class="order-2 <?php echo esc_attr( $text_cols ); ?> flex flex-col items-start gap-5 reveal-on-scroll<?php echo $image_left ? ' lg:order-2' : ' lg:order-1'; ?>">
				<?php if ( '' !== $s['role'] ) : ?>
					<div class="flex items-center gap-3">
						<span class="w-8 h-[1.5px] bg-[#815600] dark:bg-[#fec46b]"></span>
						<span class="text-[11px] sm:text-[12px] uppercase tracking-[0.2em] text-[#815600] dark:text-[#fec46b] font-bold"><?php echo esc_html( $s['role'] ); ?></span>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $s['name'] ) : ?>
					<h2 class="font-serif text-[34px] sm:text-[42px] lg:text-[52px] font-semibold text-[#14241c] dark:text-[#fdf9f1] leading-[1.08] tracking-tight">
						<?php echo esc_html( $s['name'] ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $s['quote'] ) : ?>
					<blockquote class="ev-character__quote font-serif italic text-[19px] sm:text-[22px] leading-snug text-[#815600] dark:text-[#fec46b]">
						<?php echo esc_html( '“' . $s['quote'] . '”' ); ?>
					</blockquote>
				<?php endif; ?>

				<?php if ( '' !== $s['bio'] ) : ?>
					<p class="text-[16px] sm:text-[18px] text-[#434844] dark:text-[#d4c4b2] leading-relaxed max-w-xl">
						<?php echo esc_html( $s['bio'] ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $facts ) : ?>
					<dl class="ev-character__facts w-full max-w-xl mt-1 rounded-2xl border border-[#e6dfd1] dark:border-[#36352f] bg-white/70 dark:bg-[#21201a] overflow-hidden">
						<?php foreach ( $facts as $fact ) : ?>
							<div class="flex items-start gap-3 sm:gap-4 px-4 sm:px-5 py-3.5 border-b last:border-b-0 border-[#efe8da] dark:border-[#2b2a24]">
								<span class="material-symbols-outlined text-[20px] text-[#815600] dark:text-[#fec46b] mt-0.5" aria-hidden="true"><?php echo esc_html( $fact['icon'] ); ?></span>
								<div class="min-w-0">
									<?php if ( '' !== $fact['label'] ) : ?>
										<dt class="text-[10px] sm:text-[11px] uppercase tracking-[0.18em] text-[#737874] dark:text-[#9c8f7e] font-bold"><?php echo esc_html( $fact['label'] ); ?></dt>
									<?php endif; ?>
									<dd class="mt-0.5 text-[15px] sm:text-[16px] text-[#14241c] dark:text-[#fdf9f1] font-medium"><?php echo esc_html( $fact['value'] ); ?></dd>
								</div>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</div>

			<?php if ( $image_url ) : ?>
				<div class="order-1 lg:col-span-5 reveal-on-scroll<?php echo $image_left ? ' lg:order-1' : ' lg:order-2'; ?>">
					<figure class="ev-character__portrait group relative mx-auto w-full max-w-[22rem] sm:max-w-[26rem] lg:max-w-none">
						<span class="ev-character__number" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $row + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div class="ev-character__plate">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" />
						</div>
					</figure>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
