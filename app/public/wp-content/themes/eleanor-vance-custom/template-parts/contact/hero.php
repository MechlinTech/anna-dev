<?php
/**
 * Contact page hero.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact = isset( $args['contact'] ) ? $args['contact'] : evc_contact_content();
?>
<section class="w-full bg-surface pt-28 pb-10 sm:pt-32 lg:pb-14">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="max-w-2xl reveal">
			<p class="section-kicker"><?php esc_html_e( 'Correspondence', 'eleanor-vance-custom' ); ?></p>
			<h1 class="display-section text-primary mt-3">
				<?php echo esc_html( $contact['title'] ); ?>
			</h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl mt-4">
				<?php echo esc_html( $contact['intro'] ); ?>
			</p>
		</div>
	</div>
</section>
