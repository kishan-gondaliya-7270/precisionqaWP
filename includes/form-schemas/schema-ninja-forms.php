<?php
/**
 * Ninja Forms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ninja Forms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Ninja_Forms {

	/**
	 * Get form schema
	 *
	 * @param string $form_name        Form name.
	 * @param bool   $include_recorder Whether to append the GoDAM recorder field.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name, $include_recorder = false ) {
		$schema = array(
			'settings' => array(
				'title'                 => $form_name,
				'show_title'            => 1,
				'allow_public_link'     => 0,
				'clear_complete'        => 1,
				'hide_complete'         => 1,
				'default_label_pos'     => 'above',
				'wrapper_class'         => '',
				'element_class'         => '',
				'key'                   => sanitize_title( $form_name ),
				'add_submit'            => 0,
				'currency'              => 'USD',
				'logged_in'             => '',
				'not_logged_in_msg'     => '',
				'sub_limit_number'      => '',
				'sub_limit_msg'         => __( 'The form has reached its submission limit.', 'precisionqa' ),
				'calculations'          => array(),
				'formContentData'       => array(),
				'container_styles'      => array(),
				'title_styles'          => array(),
				'row_styles'            => array(),
				'element_styles'        => array(),
				'success_msg'           => __( 'Thank you for your submission!', 'precisionqa' ),
			),
			'fields'   => array(
				array(
					'type'          => 'textbox',
					'label'         => __( 'Name', 'precisionqa' ),
					'key'           => 'name',
					'label_pos'     => 'above',
					'required'      => 1,
					'order'         => 1,
					'placeholder'   => '',
					'default'       => '',
					'wrapper_class' => '',
					'element_class' => '',
				),
				array(
					'type'          => 'email',
					'label'         => __( 'Email', 'precisionqa' ),
					'key'           => 'email',
					'label_pos'     => 'above',
					'required'      => 1,
					'order'         => 2,
					'placeholder'   => '',
					'default'       => '',
					'wrapper_class' => '',
					'element_class' => '',
				),
				array(
					'type'          => 'phone',
					'label'         => __( 'Phone', 'precisionqa' ),
					'key'           => 'phone',
					'label_pos'     => 'above',
					'required'      => 0,
					'order'         => 3,
					'placeholder'   => '',
					'default'       => '',
					'wrapper_class' => '',
					'element_class' => '',
				),
				array(
					'type'          => 'textarea',
					'label'         => __( 'Message', 'precisionqa' ),
					'key'           => 'message',
					'label_pos'     => 'above',
					'required'      => 1,
					'order'         => 4,
					'placeholder'   => '',
					'default'       => '',
					'wrapper_class' => '',
					'element_class' => '',
				),
				array(
					'type'              => 'submit',
					'label'             => __( 'Submit', 'precisionqa' ),
					'key'               => 'submit',
					'order'             => 6,
					'processing_label'  => __( 'Processing', 'precisionqa' ),
					'wrapper_class'     => '',
					'element_class'     => '',
				),
			),
		);

		if ( $include_recorder ) {
			// Insert the recorder (order 5) just before the submit button (order 6).
			$submit = array_pop( $schema['fields'] );
			$schema['fields'][] = PrecisionQA_Schema_GoDAM_Recorder::ninja_forms( 5 );
			$schema['fields'][] = $submit;
		}

		return $schema;
	}
}
