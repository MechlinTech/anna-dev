<?php
/**
 * About the author section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$about    = isset( $args['about'] ) ? $args['about'] : ev_home_about();
$identity = function_exists( 'ev_site_identity' ) ? ev_site_identity() : array( 'author_name' => 'Eleanor Vance' );
?>
<section class="w-full bg-surface-container-low py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $about['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
		<div class="lg:col-span-5 flex justify-center reveal">
			<div class="offset-frame w-full max-w-sm">
				<div class="relative z-10 aspect-[4/5] rounded-3xl overflow-hidden gold-ring bg-surface-container">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $about['alt'] ); ?>" src="<?php echo esc_url( $about['image'] ); ?>" loading="lazy" decoding="async"/>
				</div>
			</div>
		</div>
		<div class="lg:col-span-7 space-y-6 reveal">
			<span class="section-kicker"><?php echo esc_html( $about['eyebrow'] ); ?></span>
			<h2 class="display-section text-primary"><?php echo esc_html( $about['title'] ); ?></h2>
			<p class="font-body-lg text-body-lg text-on-surface-variant"><?php echo esc_html( $about['text'] ); ?></p>
			<p class="signature"><?php echo esc_html( $identity['author_name'] ); ?></p>
			<div class="pt-2">
				<a class="btn btn-forest" href="<?php echo esc_url( $about['cta']['url'] ); ?>">
					<span><?php echo esc_html( $about['cta']['label'] ); ?></span>
					<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
				</a>
			</div>
		</div>
	</div>
</section>
