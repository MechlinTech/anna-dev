<?php
/**
 * Contact page content, inquiries CPT, and AJAX form handlers.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact page copy and form labels.
 *
 * @return array<string,mixed>
 */
function evc_contact_content() {
	$identity = evc_site_identity();

	return array(
		'eyebrow'    => 'Get in Touch',
		'title'      => 'Write to ' . $identity['author_name'],
		'intro'      => 'Questions about the books, speaking invitations, press, or a note from the trail — every letter that finds its way here is read with care.',
		'form_title' => 'Send a Message',
		'form_text'  => 'Share as much detail as you like. A reply usually follows within a few days.',
		'success'    => 'Message sent. We will write back soon.',
		'error'      => 'Something went wrong. Please try again in a moment.',
		'details'    => array(
			array(
				'icon'  => 'mail',
				'label' => 'Email',
				'value' => $identity['email'],
				'url'   => 'mailto:' . $identity['email'],
			),
			array(
				'icon'  => 'public',
				'label' => 'Instagram',
				'value' => '@' . ltrim( (string) ( $identity['instagram_handle'] ?? 'eleanorvance' ), '@' ),
				'url'   => $identity['instagram'],
			),
			array(
				'icon'  => 'schedule',
				'label' => 'Response time',
				'value' => $identity['response_time'] ?? 'Within 2–3 business days',
				'url'   => '',
			),
		),
		'fields'     => array(
			'name'    => array(
				'label'       => 'Your name',
				'placeholder' => 'Your name',
			),
			'email'   => array(
				'label'       => 'Your email',
				'placeholder' => 'you@example.com',
			),
			'subject' => array(
				'label'       => 'Subject',
				'placeholder' => 'What is this about?',
			),
			'message' => array(
				'label'       => 'Message',
				'placeholder' => 'Share a question, review, or note from the trail...',
			),
		),
	);
}

/**
 * Permalink for the Contact page.
 *
 * @return string
 */
function evc_contact_url() {
	$page_id = (int) get_option( 'evc_contact_page_id', 0 );
	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	$page = get_page_by_path( 'contact' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/contact/' );
}

/**
 * Create the Contact page once when the theme is activated.
 */
function evc_ensure_contact_page() {
	$page_id = (int) get_option( 'evc_contact_page_id', 0 );
	if ( $page_id ) {
		$page = get_post( $page_id );
		if ( $page instanceof WP_Post && 'trash' !== $page->post_status ) {
			return;
		}
	}

	$existing = get_page_by_path( 'contact' );
	if ( $existing instanceof WP_Post ) {
		update_option( 'evc_contact_page_id', (int) $existing->ID );
		return;
	}

	$created = wp_insert_post(
		array(
			'post_title'   => __( 'Contact', 'eleanor-vance-custom' ),
			'post_name'    => 'contact',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
			'post_author'  => 1,
		),
		true
	);

	if ( ! is_wp_error( $created ) && $created ) {
		update_option( 'evc_contact_page_id', (int) $created );
	}
}
add_action( 'after_switch_theme', 'evc_ensure_contact_page' );

/**
 * Register inquiries custom post type.
 */
function evc_register_inquiry_cpt() {
	register_post_type(
		'evc_inquiry',
		array(
			'labels'              => array(
				'name'          => __( 'Inquiries', 'eleanor-vance-custom' ),
				'singular_name' => __( 'Inquiry', 'eleanor-vance-custom' ),
				'menu_name'     => __( 'Inquiries', 'eleanor-vance-custom' ),
				'edit_item'     => __( 'View Inquiry', 'eleanor-vance-custom' ),
				'search_items'  => __( 'Search Inquiries', 'eleanor-vance-custom' ),
				'not_found'     => __( 'No inquiries found.', 'eleanor-vance-custom' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 26,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'hierarchical'        => false,
			'supports'            => array( 'title', 'editor' ),
			'has_archive'         => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'evc_register_inquiry_cpt' );

/**
 * Client IP for lightweight rate limiting.
 *
 * @return string
 */
function evc_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : 'unknown';
	return sanitize_text_field( $ip );
}

/**
 * Whether the current IP is rate-limited.
 *
 * @param string $bucket Bucket key.
 * @return bool
 */
function evc_is_rate_limited( $bucket ) {
	$key = 'evc_rl_' . md5( $bucket . '|' . evc_client_ip() );
	return (bool) get_transient( $key );
}

/**
 * Mark the current IP as rate-limited.
 *
 * @param string $bucket  Bucket key.
 * @param int    $seconds Seconds to block.
 */
function evc_mark_rate_limited( $bucket, $seconds = 45 ) {
	$key = 'evc_rl_' . md5( $bucket . '|' . evc_client_ip() );
	set_transient( $key, 1, $seconds );
}

/**
 * Persist an inquiry and send notification email.
 *
 * @param array<string,string> $data Inquiry payload.
 * @return array{ok:bool,message:string,id?:int}
 */
function evc_save_inquiry( $data ) {
	$name    = sanitize_text_field( $data['name'] ?? '' );
	$email   = sanitize_email( $data['email'] ?? '' );
	$subject = sanitize_text_field( $data['subject'] ?? '' );
	$message = sanitize_textarea_field( $data['message'] ?? '' );
	$type    = sanitize_key( $data['type'] ?? 'contact' );

	if ( ! in_array( $type, array( 'contact', 'newsletter' ), true ) ) {
		$type = 'contact';
	}

	if ( ! is_email( $email ) ) {
		return array(
			'ok'      => false,
			'message' => __( 'Please enter a valid email address.', 'eleanor-vance-custom' ),
		);
	}

	if ( 'newsletter' === $type ) {
		$name    = $name ? $name : 'Newsletter subscriber';
		$subject = $subject ? $subject : 'Newsletter signup';
		$message = $message ? $message : 'Subscribed to Letters from the Realm.';
	} else {
		if ( '' === $name || '' === $message ) {
			return array(
				'ok'      => false,
				'message' => __( 'Please complete the required fields.', 'eleanor-vance-custom' ),
			);
		}
		if ( '' === $subject ) {
			$subject = 'Website inquiry';
		}
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'evc_inquiry',
			'post_status'  => 'private',
			'post_title'   => $name,
			'post_content' => $message,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return array(
			'ok'      => false,
			'message' => __( 'Unable to save your message right now.', 'eleanor-vance-custom' ),
		);
	}

	update_post_meta( $post_id, '_evc_inquiry_email', $email );
	update_post_meta( $post_id, '_evc_inquiry_subject', $subject );
	update_post_meta( $post_id, '_evc_inquiry_type', $type );

	$identity = evc_site_identity();
	$to       = sanitize_email( $identity['email'] );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	$mail_subject = sprintf(
		'[%1$s] %2$s',
		'newsletter' === $type ? 'Newsletter' : 'Contact',
		$subject
	);

	$mail_body = "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\nType: {$type}\n\n{$message}\n";
	$headers   = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = is_email( $to ) ? wp_mail( $to, $mail_subject, $mail_body, $headers ) : false;

	if ( ! $sent ) {
		return array(
			'ok'      => true,
			'id'      => (int) $post_id,
			'message' => __( 'Your message was saved. Email delivery may be delayed.', 'eleanor-vance-custom' ),
		);
	}

	return array(
		'ok'      => true,
		'id'      => (int) $post_id,
		'message' => 'contact' === $type
			? __( 'Message sent. We will write back soon.', 'eleanor-vance-custom' )
			: __( 'Welcome to the realm — you are on the list.', 'eleanor-vance-custom' ),
	);
}

/**
 * Shared AJAX nonce and rate-limit guard.
 *
 * @param string $bucket Rate-limit bucket.
 */
function evc_ajax_prepare( $bucket ) {
	check_ajax_referer( 'evc_forms', 'nonce' );

	if ( evc_is_rate_limited( $bucket ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Please wait a moment before trying again.', 'eleanor-vance-custom' ) ),
			429
		);
	}
}

/**
 * Handle contact form AJAX submission.
 */
function evc_ajax_contact() {
	evc_ajax_prepare( 'contact' );

	$result = evc_save_inquiry(
		array(
			'type'    => 'contact',
			'name'    => isset( $_POST['name'] ) ? wp_unslash( $_POST['name'] ) : '',
			'email'   => isset( $_POST['email'] ) ? wp_unslash( $_POST['email'] ) : '',
			'subject' => isset( $_POST['subject'] ) ? wp_unslash( $_POST['subject'] ) : '',
			'message' => isset( $_POST['message'] ) ? wp_unslash( $_POST['message'] ) : '',
		)
	);

	if ( empty( $result['ok'] ) ) {
		wp_send_json_error( array( 'message' => $result['message'] ), 400 );
	}

	evc_mark_rate_limited( 'contact', 45 );
	wp_send_json_success( array( 'message' => $result['message'] ) );
}
add_action( 'wp_ajax_evc_contact', 'evc_ajax_contact' );
add_action( 'wp_ajax_nopriv_evc_contact', 'evc_ajax_contact' );

/**
 * Handle newsletter signup AJAX submission.
 */
function evc_ajax_newsletter() {
	evc_ajax_prepare( 'newsletter' );

	$result = evc_save_inquiry(
		array(
			'type'  => 'newsletter',
			'name'  => '',
			'email' => isset( $_POST['email'] ) ? wp_unslash( $_POST['email'] ) : '',
		)
	);

	if ( empty( $result['ok'] ) ) {
		wp_send_json_error( array( 'message' => $result['message'] ), 400 );
	}

	evc_mark_rate_limited( 'newsletter', 45 );
	wp_send_json_success( array( 'message' => $result['message'] ) );
}
add_action( 'wp_ajax_evc_newsletter', 'evc_ajax_newsletter' );
add_action( 'wp_ajax_nopriv_evc_newsletter', 'evc_ajax_newsletter' );
