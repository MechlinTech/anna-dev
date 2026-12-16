<?php
/**
 * Dedicated Contact page template (slug: contact).
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact = evc_contact_content();
?>
<main id="primary" class="w-full bg-surface" data-page="contact">
	<?php get_template_part( 'template-parts/contact/hero', null, array( 'contact' => $contact ) ); ?>

	<section class="w-full pb-16 lg:pb-24 bg-surface">
		<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
			<div class="lg:col-span-5">
				<?php get_template_part( 'template-parts/contact/details', null, array( 'contact' => $contact ) ); ?>
			</div>

			<div class="lg:col-span-7 reveal">
				<div class="story-card is-static p-5 sm:p-8 lg:p-10">
					<div class="mb-6 space-y-2">
						<h2 class="font-headline-md text-headline-md text-primary"><?php echo esc_html( $contact['form_title'] ); ?></h2>
						<p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( $contact['form_text'] ); ?></p>
					</div>
					<?php get_template_part( 'template-parts/forms/contact', null, array( 'contact' => $contact ) ); ?>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
