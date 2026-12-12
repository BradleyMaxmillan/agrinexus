<?php
/**
 * Contact Form 7 spam validation.
 *
 * Adds a low-friction honeypot check used by the Contact and Consultation
 * forms. The field is visually hidden; real users leave it empty.
 *
 * @package Agrinexus_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reject submissions that fill the honeypot field.
 *
 * @param WPCF7_Validation $result Validation result.
 * @param WPCF7_FormTag    $tag    Form tag.
 * @return WPCF7_Validation
 */
function agx_core_validate_honeypot( $result, $tag ) {
	if ( ! is_object( $tag ) || 'agx-hp' !== $tag->name ) {
		return $result;
	}

	$submission = WPCF7_Submission::get_instance();
	$value      = $submission ? $submission->get_posted_data( $tag->name ) : '';

	if ( is_array( $value ) ) {
		$value = implode( '', $value );
	}

	if ( '' !== trim( (string) $value ) ) {
		$result->invalidate(
			$tag,
			__( 'This submission could not be sent. Please try again or email info@agrinexuskenya.com.', 'agrinexus-core' )
		);
	}

	return $result;
}
add_filter( 'wpcf7_validate_text', 'agx_core_validate_honeypot', 10, 2 );
add_filter( 'wpcf7_validate_text*', 'agx_core_validate_honeypot', 10, 2 );

/**
 * Add a per-submission nonce to every Contact Form 7 form.
 *
 * Contact Form 7 disables its built-in nonce for logged-out visitors. This
 * independent token protects public form posts without requiring a login.
 *
 * @param array<string,string> $fields Hidden fields.
 * @return array<string,string>
 */
function agx_core_form_hidden_fields( $fields ) {
	$fields['agx_form_nonce'] = wp_create_nonce( 'agx_form_submit' );

	return $fields;
}
add_filter( 'wpcf7_form_hidden_fields', 'agx_core_form_hidden_fields' );

/**
 * Reject a submission without a valid form nonce.
 *
 * @param bool             $spam       Current spam status.
 * @param WPCF7_Submission $submission Submission.
 * @return bool
 */
function agx_core_verify_form_nonce( $spam, $submission ) {
	if ( $spam ) {
		return $spam;
	}

	$nonce = isset( $_POST['agx_form_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['agx_form_nonce'] ) ) : '';

	return ! wp_verify_nonce( $nonce, 'agx_form_submit' );
}
add_filter( 'wpcf7_spam', 'agx_core_verify_form_nonce', 20, 2 );

/**
 * Route Contact Enquiry notifications by the selected enquiry type.
 *
 * @param array             $components Mail components.
 * @param WPCF7_ContactForm $form       Current form.
 * @param WPCF7_Mail        $mail       Mail object.
 * @return array
 */
function agx_core_route_contact_enquiry( $components, $form, $mail ) {
	if ( ! $form || 'Contact Enquiry' !== $form->title() ) {
		return $components;
	}

	$submission = WPCF7_Submission::get_instance();
	$type       = $submission ? $submission->get_posted_data( 'enquiry-type' ) : '';

	if ( is_array( $type ) ) {
		$type = reset( $type );
	}

	$type = trim( (string) $type );

	$recipients = array(
		'General enquiry'     => 'info@agrinexuskenya.com',
		'Partnership'         => 'partnerships@agrinexuskenya.com',
		'Proposal / business' => 'director@agrinexuskenya.com',
	);

	if ( isset( $recipients[ $type ] ) ) {
		$components['recipient'] = $recipients[ $type ];
	}

	return $components;
}
add_filter( 'wpcf7_mail_components', 'agx_core_route_contact_enquiry', 10, 3 );
