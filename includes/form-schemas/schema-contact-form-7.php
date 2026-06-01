<?php
/**
 * Contact Form 7 Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact Form 7 schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Contact_Form_7 {

	/**
	 * Get form schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name ) {
		// CF7 form template.
		$form_template = '<label> ' . __( 'Your Name', 'precisionqa' ) . ' (required)
    [text* your-name autocomplete:name] </label>

<label> ' . __( 'Your Email', 'precisionqa' ) . ' (required)
    [email* your-email autocomplete:email] </label>

<label> ' . __( 'Phone', 'precisionqa' ) . '
    [tel your-phone autocomplete:tel] </label>

<label> ' . __( 'Your Message', 'precisionqa' ) . ' (required)
    [textarea* your-message] </label>

[submit "' . __( 'Submit', 'precisionqa' ) . '"]';

		return array(
			'form'     => $form_template,
			'mail'     => array(
				'active'             => true,
				'subject'            => sprintf(
					/* translators: 1: Blog name, 2: Form name. */
					'[%1$s] %2$s',
					get_bloginfo( 'name' ),
					$form_name
				),
				'sender'             => get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>',
				'recipient'          => get_option( 'admin_email' ),
				'body'               => __( 'From: [your-name] <[your-email]>', 'precisionqa' ) . "\n" .
					__( 'Phone: [your-phone]', 'precisionqa' ) . "\n\n" .
					__( 'Message:', 'precisionqa' ) . "\n" .
					'[your-message]' . "\n\n" .
					'-- ' . "\n" .
					__( 'This e-mail was sent from a contact form on', 'precisionqa' ) . ' ' . get_bloginfo( 'name' ) . ' (' . get_bloginfo( 'url' ) . ')',
				'additional_headers' => 'Reply-To: [your-email]',
				'attachments'        => '',
				'use_html'           => false,
				'exclude_blank'      => false,
			),
			'messages' => array(
				'mail_sent_ok'             => __( 'Thank you for your message. It has been sent.', 'precisionqa' ),
				'mail_sent_ng'             => __( 'There was an error trying to send your message. Please try again later.', 'precisionqa' ),
				'validation_error'         => __( 'One or more fields have an error. Please check and try again.', 'precisionqa' ),
				'spam'                     => __( 'There was an error trying to send your message. Please try again later.', 'precisionqa' ),
				'accept_terms'             => __( 'You must accept the terms and conditions before sending your message.', 'precisionqa' ),
				'invalid_required'         => __( 'Please fill out this field.', 'precisionqa' ),
				'invalid_too_long'         => __( 'The field is too long.', 'precisionqa' ),
				'invalid_too_short'        => __( 'The field is too short.', 'precisionqa' ),
				'invalid_email'            => __( 'Please enter a valid email address.', 'precisionqa' ),
				'invalid_url'              => __( 'Please enter a valid URL.', 'precisionqa' ),
				'invalid_tel'              => __( 'Please enter a valid telephone number.', 'precisionqa' ),
				'invalid_number'           => __( 'Please enter a valid number.', 'precisionqa' ),
				'invalid_date'             => __( 'Please enter a valid date.', 'precisionqa' ),
				'date_too_early'           => __( 'The date is too early.', 'precisionqa' ),
				'date_too_late'            => __( 'The date is too late.', 'precisionqa' ),
				'upload_failed'            => __( 'There was an error uploading the file.', 'precisionqa' ),
				'upload_file_type_invalid' => __( 'You are not allowed to upload files of this type.', 'precisionqa' ),
				'upload_file_too_large'    => __( 'The uploaded file is too large.', 'precisionqa' ),
				'upload_failed_php_error'  => __( 'There was an error uploading the file.', 'precisionqa' ),
			),
		);
	}
}
