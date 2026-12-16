<?php
/**
 * Welcome / prologue section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$welcome = isset( $args['welcome'] ) ? $args['welcome'] : evc_home_welcome();
?>
<section class="w-full bg-surface-container-lowest py-16 sm:py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $welcome['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
		<div class="lg:col-span-6 reveal">
			<h2 class="display-section text-primary"><?php echo esc_html( $welcome['title'] ); ?></h2>
			<p class="drop-cap font-body-lg text-body-lg text-on-surface-variant mt-6"><?php echo esc_html( $welcome['text'] ); ?></p>
			<blockquote class="pull-quote mt-6"><?php echo esc_html( $welcome['quote'] ); ?></blockquote>
			<?php if ( ! empty( $welcome['stats'] ) ) : ?>
				<dl class="stat-row mt-8">
					<?php foreach ( $welcome['stats'] as $stat ) : ?>
						<div>
							<dt><?php echo esc_html( $stat['value'] ); ?></dt>
							<dd><?php echo esc_html( $stat['label'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<div class="mt-8">
				<a class="btn btn-outline" href="<?php echo esc_url( $welcome['cta']['url'] ); ?>">
					<span><?php echo esc_html( $welcome['cta']['label'] ); ?></span>
				</a>
			</div>
		</div>
		<div class="lg:col-span-6 reveal">
			<figure class="welcome-figure">
				<div class="welcome-frame">
					<img alt="<?php echo esc_attr( $welcome['alt'] ); ?>" src="<?php echo esc_url( $welcome['image'] ); ?>" width="960" height="720" loading="lazy" decoding="async"/>
				</div>
				<figcaption><?php echo esc_html( $welcome['caption'] ); ?></figcaption>
			</figure>
		</div>
	</div>
</section>
