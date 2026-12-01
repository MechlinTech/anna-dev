<?php
/**
 * Footer link columns from shared config.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$footer  = isset( $args['footer'] ) ? $args['footer'] : ev_footer_config();
$columns = isset( $footer['columns'] ) ? $footer['columns'] : array();
?>
<div class="lg:col-span-4 reveal">
	<?php foreach ( $columns as $column ) : ?>
		<div>
			<h3 class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed mb-space-md">
				<?php echo esc_html( $column['title'] ); ?>
			</h3>
			<ul class="space-y-space-sm">
				<?php foreach ( $column['links'] as $link ) : ?>
					<li>
						<a
							class="font-body-sm text-body-sm text-on-primary/70 hover:text-secondary-fixed transition-colors"
							href="<?php echo esc_url( $link['url'] ); ?>"
							<?php echo 0 === strpos( (string) $link['url'], 'mailto:' ) ? '' : ( 0 === strpos( (string) $link['url'], 'http' ) && false === strpos( (string) $link['url'], home_url() ) ? 'target="_blank" rel="noopener noreferrer"' : '' ); ?>
						>
							<?php echo esc_html( $link['label'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endforeach; ?>
</div>
