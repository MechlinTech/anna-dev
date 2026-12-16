<?php
/**
 * Footer link columns.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer  = isset( $args['footer'] ) ? $args['footer'] : evc_footer_config();
$columns = isset( $footer['columns'] ) ? $footer['columns'] : array();
?>
<div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 gap-8 sm:gap-6 reveal">
	<?php foreach ( $columns as $column ) : ?>
		<div class="min-w-0">
			<h3 class="font-label-sm text-label-sm uppercase tracking-widest text-secondary mb-4">
				<?php echo esc_html( $column['title'] ); ?>
			</h3>
			<ul class="space-y-2.5">
				<?php foreach ( $column['links'] as $link ) : ?>
					<li>
						<a class="footer-link" href="<?php echo esc_url( $link['url'] ); ?>">
							<?php echo esc_html( $link['label'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endforeach; ?>
</div>
