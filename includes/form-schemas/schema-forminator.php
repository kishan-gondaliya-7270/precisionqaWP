<?php
/**
 * Forminator Forms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Forminator Forms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Forminator {

	/**
	 * Get form schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name ) {
		return array(
			'status'        => 'publish',
			'version'       => '1.0',
			'type'          => 'custom-form',
			'settings'      => array(
				'formName'                 => $form_name,
				'form-type'                => 'default',
				'submission-behaviour'     => 'behaviour-thankyou',
				'thankyou-message'         => __( 'Thank you for your submission!', 'precisionqa' ),
				'submitData'               => array(
					'custom-submit-text' => __( 'Submit', 'precisionqa' ),
					'custom-invalid-form-message' => __( 'Please correct the errors before submitting.', 'precisionqa' ),
				),
				'enable-ajax'              => 'true',
				'validation-inline'        => true,
				'form-border-style'        => 'none',
				'form-padding'             => '',
				'form-border'              => '',
				'cform-label-font-family'  => '',
				'cform-label-custom-font'  => '',
				'cform-label-font-size'    => '12',
				'cform-label-font-weight'  => 'bold',
				'use-admin-email'          => true,
				'admin-email-recipients'   => '',
				'admin-email-title'        => sprintf(
					/* translators: %s: Form name. */
					__( 'New submission from %s', 'precisionqa' ),
					$form_name
				),
				'admin-email-editor'       => '{all_fields}',
			),
			'wrappers'      => array(
				array(
					'wrapper_id' => 'wrapper-1',
					'fields'     => array(
						array(
							'element_id'  => 'name-1',
							'type'        => 'name',
							'cols'        => 12,
							'required'    => 'true',
							'field_label' => __( 'Name', 'precisionqa' ),
							'placeholder' => '',
							'prefix'      => false,
							'fname'       => true,
							'mname'       => false,
							'lname'       => false,
						),
					),
				),
				array(
					'wrapper_id' => 'wrapper-2',
					'fields'     => array(
						array(
							'element_id'  => 'email-1',
							'type'        => 'email',
							'cols'        => 12,
							'required'    => 'true',
							'field_label' => __( 'Email', 'precisionqa' ),
							'placeholder' => '',
							'validation'  => true,
						),
					),
				),
				array(
					'wrapper_id' => 'wrapper-3',
					'fields'     => array(
						array(
							'element_id'  => 'phone-1',
							'type'        => 'phone',
							'cols'        => 12,
							'required'    => 'false',
							'field_label' => __( 'Phone', 'precisionqa' ),
							'placeholder' => '',
							'validation'  => true,
						),
					),
				),
				array(
					'wrapper_id' => 'wrapper-4',
					'fields'     => array(
						array(
							'element_id'  => 'textarea-1',
							'type'        => 'textarea',
							'cols'        => 12,
							'required'    => 'true',
							'field_label' => __( 'Message', 'precisionqa' ),
							'placeholder' => '',
							'input_type'  => 'line',
							'limit'       => 0,
							'limit_type'  => 'characters',
						),
					),
				),
			),
			'notifications' => array(
				array(
					'slug'             => 'notification-1',
					'label'            => __( 'Admin Notification', 'precisionqa' ),
					'email-recipients' => 'default',
					'recipients'       => get_option( 'admin_email' ),
					'email-subject'    => sprintf(
						/* translators: %s: Form name. */
						__( 'New submission from %s', 'precisionqa' ),
						$form_name
					),
					'email-editor'     => '{all_fields}',
					'email-attachment' => 'false',
				),
			),
		);
	}
}
