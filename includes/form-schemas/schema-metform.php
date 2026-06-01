<?php
/**
 * MetForm Schema
 *
 * MetForm forms are Elementor documents. The form body is stored as an Elementor
 * element tree in the `_elementor_data` post meta (a JSON-encoded array of
 * elements), alongside `_elementor_edit_mode`, `_wp_page_template`, and the
 * MetForm settings meta `metform_form__form_setting`.
 *
 * Widget types: mf-text, mf-email, mf-textarea, mf-button.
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
	 * Generate an 8-char hex element id (Elementor convention).
	 *
	 * @return string
	 */
	private static function el_id() {
		return bin2hex( random_bytes( 4 ) );
	}

	/**
	 * Build a single MetForm input/textarea widget element.
	 *
	 * @param string $widget_type Widget type (mf-text, mf-email, mf-textarea).
	 * @param string $label       Field label.
	 * @param string $name        Unique field name.
	 * @param bool   $required    Whether the field is required.
	 * @return array Elementor widget element.
	 */
	private static function field_widget( $widget_type, $label, $name, $required ) {
		return array(
			'id'         => self::el_id(),
			'elType'     => 'widget',
			'widgetType' => $widget_type,
			'isInner'    => false,
			'elements'   => array(),
			'settings'   => array(
				'mf_input_label'                      => $label,
				'mf_input_name'                       => $name,
				'mf_input_required'                   => $required ? 'yes' : 'no',
				'mf_input_validation_warning_message' => __( 'This field is required.', 'precisionqa' ),
			),
		);
	}

	/**
	 * Get form schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array ( elementor_data + settings ).
	 */
	public static function get_schema( $form_name ) {
		$elementor_data = array(
			array(
				'id'       => self::el_id(),
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => array(),
				'elements' => array(
					self::field_widget( 'mf-text', __( 'Name', 'precisionqa' ), 'mf-name', true ),
					self::field_widget( 'mf-email', __( 'Email', 'precisionqa' ), 'mf-email', true ),
					self::field_widget( 'mf-textarea', __( 'Message', 'precisionqa' ), 'mf-message', false ),
					array(
						'id'         => self::el_id(),
						'elType'     => 'widget',
						'widgetType' => 'mf-button',
						'isInner'    => false,
						'elements'   => array(),
						'settings'   => array(
							'mf_btn_text' => __( 'Submit', 'precisionqa' ),
						),
					),
				),
			),
		);

		return array(
			'elementor_data' => $elementor_data,
			'settings'       => array(
				'form_title'                => $form_name,
				'form_type'                 => 'contact',
				'success_message'           => __( 'Thank you! Form submitted successfully.', 'precisionqa' ),
				'store_entries'             => '1',
				'enable_admin_notification' => 'yes',
				'admin_email'               => get_option( 'admin_email' ),
				'admin_email_subject'       => sprintf(
					/* translators: %s: Form name. */
					__( 'New submission from %s', 'precisionqa' ),
					$form_name
				),
				'admin_email_from'          => get_option( 'admin_email' ),
				'admin_email_from_name'     => get_bloginfo( 'name' ),
				'admin_email_reply_to'      => get_option( 'admin_email' ),
				'hide_form_after_submission' => '',
				'redirect_to'               => '',
			),
		);
	}
}
