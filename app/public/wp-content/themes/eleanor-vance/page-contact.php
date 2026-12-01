<?php
/**
 * Dedicated Contact page template (slug: contact).
 *
 * @package Eleanor_Vance
 */

get_header();

$contact = ev_contact_content();
?>
<main class="w-full bg-surface" data-page="contact">
	<?php get_template_part( 'template-parts/contact/hero', null, array( 'contact' => $contact ) ); ?>

	<section class="w-full py-16 lg:py-24">
		<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter lg:gap-12">
			<div class="lg:col-span-5">
				<?php get_template_part( 'template-parts/contact/details', null, array( 'contact' => $contact ) ); ?>
			</div>

			<div class="lg:col-span-7 reveal">
				<div class="rounded-xl bg-surface-container-lowest shadow-sm border border-outline-variant/30 p-space-lg sm:p-space-xl">
					<div class="mb-space-lg space-y-space-sm">
						<h2 class="font-headline-sm text-headline-sm text-primary"><?php echo esc_html( $contact['form_title'] ); ?></h2>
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
