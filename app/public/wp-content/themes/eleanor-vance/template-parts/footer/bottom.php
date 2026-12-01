<?php
/**
 * Footer bottom legal bar.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$footer = isset( $args['footer'] ) ? $args['footer'] : ev_footer_config();
$bottom = $footer['bottom'];
?>
<div class="border-t border-white/10 mt-space-xl pt-space-md">
	<div class="max-w-7xl mx-auto px-margin flex flex-col sm:flex-row sm:items-center sm:justify-between gap-space-sm">
		<p class="font-body-sm text-body-sm text-on-primary/60">
			<?php echo esc_html( $bottom['copyright'] ); ?>
		</p>
		<p class="font-body-sm text-body-sm text-on-primary/50">
			<?php echo esc_html( $bottom['note'] ); ?>
		</p>
	</div>
</div>
