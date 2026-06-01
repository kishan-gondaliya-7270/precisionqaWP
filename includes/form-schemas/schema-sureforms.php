<?php
/**
 * SureForms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SureForms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_SureForms {

	/**
	 * Get form schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name ) {
		// SureForms uses Gutenberg blocks for form fields.
		$content  = '<!-- wp:jeradev/input {"label":"' . esc_attr__( 'Name', 'precisionqa' ) . '","required":true,"fieldType":"text"} /-->' . "\n";
		$content .= '<!-- wp:jeradev/input {"label":"' . esc_attr__( 'Email', 'precisionqa' ) . '","required":true,"fieldType":"email"} /-->' . "\n";
		$content .= '<!-- wp:jeradev/input {"label":"' . esc_attr__( 'Phone', 'precisionqa' ) . '","required":false,"fieldType":"tel"} /-->' . "\n";
		$content .= '<!-- wp:jeradev/textarea {"label":"' . esc_attr__( 'Message', 'precisionqa' ) . '","required":true} /-->' . "\n";
		$content .= '<!-- wp:jeradev/submit {"text":"' . esc_attr__( 'Submit', 'precisionqa' ) . '"} /-->';

		return array(
			'content' => $content,
			'meta'    => array(
				'_jeradev_form_settings' => array(
					'submit_button_text'     => __( 'Submit', 'precisionqa' ),
					'success_message'        => __( 'Thank you for your submission!', 'precisionqa' ),
					'submit_type'            => 'message',
					'email_notification'     => true,
					'email_to'               => get_option( 'admin_email' ),
					'email_subject'          => sprintf(
						/* translators: %s: Form name. */
						__( 'New submission from %s', 'precisionqa' ),
						$form_name
					),
					'email_from_name'        => get_bloginfo( 'name' ),
					'email_from_email'       => get_option( 'admin_email' ),
					'email_reply_to'         => '',
					'email_body'             => '{all_fields}',
					'store_entries'          => true,
					'honeypot'               => true,
				),
			),
		);
	}
}
