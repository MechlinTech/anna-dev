<?php
/**
 * About the author section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about    = isset( $args['about'] ) ? $args['about'] : evc_home_about();
$identity = evc_site_identity();
?>
<section class="w-full bg-surface py-16 sm:py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $about['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
		<div class="lg:col-span-5 reveal">
			<figure class="author-portrait">
				<img alt="<?php echo esc_attr( $about['alt'] ); ?>" src="<?php echo esc_url( $about['image'] ); ?>" width="800" height="1000" loading="lazy" decoding="async"/>
				<figcaption>
					<strong><?php echo esc_html( $identity['author_name'] ); ?></strong>
					<span><?php echo esc_html( $about['role'] ); ?></span>
				</figcaption>
			</figure>
		</div>
		<div class="lg:col-span-7 reveal">
			<h2 class="display-section text-primary"><?php echo esc_html( $about['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-surface-variant mt-5"><?php echo esc_html( $about['text'] ); ?></p>
			<?php if ( ! empty( $about['stats'] ) ) : ?>
				<dl class="stat-row mt-8">
					<?php foreach ( $about['stats'] as $stat ) : ?>
						<div>
							<dt><?php echo esc_html( $stat['value'] ); ?></dt>
							<dd><?php echo esc_html( $stat['label'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<div class="mt-8">
				<a class="btn btn-forest" href="<?php echo esc_url( $about['cta']['url'] ); ?>">
					<span><?php echo esc_html( $about['cta']['label'] ); ?></span>
				</a>
			</div>
		</div>
	</div>
</section>
