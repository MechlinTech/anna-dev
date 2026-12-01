<?php
/**
 * Reusable contact inquiry form.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$contact = isset( $args['contact'] ) ? $args['contact'] : ev_contact_content();
$fields  = $contact['fields'];
?>
<form class="space-y-space-md" data-contact-form novalidate>
	<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
		<div>
			<label class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-space-xs" for="contact-name">
				<?php echo esc_html( $fields['name']['label'] ); ?>
			</label>
			<input
				class="form-field"
				id="contact-name"
				name="name"
				type="text"
				autocomplete="name"
				placeholder="<?php echo esc_attr( $fields['name']['placeholder'] ); ?>"
				required
			/>
		</div>
		<div>
			<label class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-space-xs" for="contact-email">
				<?php echo esc_html( $fields['email']['label'] ); ?>
			</label>
			<input
				class="form-field"
				id="contact-email"
				name="email"
				type="email"
				autocomplete="email"
				placeholder="<?php echo esc_attr( $fields['email']['placeholder'] ); ?>"
				required
			/>
		</div>
	</div>

	<div>
		<label class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-space-xs" for="contact-subject">
			<?php echo esc_html( $fields['subject']['label'] ); ?>
		</label>
		<input
			class="form-field"
			id="contact-subject"
			name="subject"
			type="text"
			placeholder="<?php echo esc_attr( $fields['subject']['placeholder'] ); ?>"
		/>
	</div>

	<div>
		<label class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-space-xs" for="contact-message">
			<?php echo esc_html( $fields['message']['label'] ); ?>
		</label>
		<textarea
			class="form-field min-h-[140px] resize-y"
			id="contact-message"
			name="message"
			placeholder="<?php echo esc_attr( $fields['message']['placeholder'] ); ?>"
			required
		></textarea>
	</div>

	<button
		class="inline-flex items-center justify-center gap-space-sm px-6 py-3.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-all duration-300 hover:-translate-y-0.5"
		type="submit"
		data-contact-submit
	>
		<span>Send Message</span>
		<span class="material-symbols-outlined text-[18px]">send</span>
	</button>

	<p class="form-note" data-contact-note aria-live="polite"></p>
</form>
