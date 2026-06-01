<?php
/**
 * MetForm Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * MetForm schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_MetForm {

	/**
	 * Get form schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name ) {
		// MetForm uses Elementor-style content stored as post meta.
		// For a basic form, we create minimal content.
		$content = '';

		return array(
			'content'  => $content,
			'settings' => array(
				'form_title'                 => $form_name,
				'success_message'            => __( 'Thank you for your submission!', 'precisionqa' ),
				'enable_admin_notification'  => 'yes',
				'admin_email'                => get_option( 'admin_email' ),
				'admin_email_subject'        => sprintf(
					/* translators: %s: Form name. */
					__( 'New submission from %s', 'precisionqa' ),
					$form_name
				),
				'admin_email_body'           => '{all-fields}',
				'admin_email_from'           => get_option( 'admin_email' ),
				'admin_email_from_name'      => get_bloginfo( 'name' ),
				'admin_email_reply_to'       => get_option( 'admin_email' ),
				'capture_user_browser_data'  => '',
				'hide_form_after_submission' => '',
				'store_entries'              => 'yes',
				'limit_total_entries_status' => '',
				'require_login_status'       => '',
				'redirect_to'                => '',
				'enable_user_notification'   => '',
				'form_type'                  => 'contact',
			),
		);
	}
}
