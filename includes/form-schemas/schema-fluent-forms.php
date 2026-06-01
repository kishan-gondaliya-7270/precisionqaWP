<?php
/**
 * Fluent Forms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fluent Forms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Fluent_Forms {

	/**
	 * Get form schema
	 *
	 * @param string $form_name        Form name.
	 * @param bool   $include_recorder Whether to append the GoDAM recorder field.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name, $include_recorder = false ) {
		$schema = array(
			'fields' => array(
				'fields' => array(
					array(
						'element'    => 'input_name',
						'attributes' => array(
							'name'      => 'names',
							'data-type' => 'simple-text',
						),
						'settings'   => array(
							'container_class'   => '',
							'admin_field_label' => __( 'Name', 'precisionqa' ),
							'label'             => __( 'Name', 'precisionqa' ),
							'label_placement'   => '',
							'help_message'      => '',
							'validation_rules'  => array(
								'required' => array(
									'value'   => true,
									'message' => __( 'This field is required', 'precisionqa' ),
								),
							),
						),
					),
					array(
						'element'    => 'input_email',
						'attributes' => array(
							'type'        => 'email',
							'name'        => 'email',
							'placeholder' => '',
						),
						'settings'   => array(
							'container_class' => '',
							'label'           => __( 'Email', 'precisionqa' ),
							'label_placement' => '',
							'help_message'    => '',
							'validation_rules' => array(
								'required' => array(
									'value'   => true,
									'message' => __( 'This field is required', 'precisionqa' ),
								),
								'email'    => array(
									'value'   => true,
									'message' => __( 'This field must contain a valid email', 'precisionqa' ),
								),
							),
						),
					),
					array(
						'element'    => 'phone',
						'attributes' => array(
							'name'        => 'phone',
							'placeholder' => '',
						),
						'settings'   => array(
							'container_class' => '',
							'label'           => __( 'Phone', 'precisionqa' ),
							'label_placement' => '',
							'help_message'    => '',
							'validation_rules' => array(
								'required' => array(
									'value'   => false,
									'message' => __( 'This field is required', 'precisionqa' ),
								),
							),
						),
					),
					array(
						'element'    => 'textarea',
						'attributes' => array(
							'name'        => 'message',
							'rows'        => 4,
							'cols'        => 2,
							'placeholder' => '',
						),
						'settings'   => array(
							'container_class'   => '',
							'label'             => __( 'Message', 'precisionqa' ),
							'admin_field_label' => '',
							'label_placement'   => '',
							'help_message'      => '',
							'validation_rules'  => array(
								'required' => array(
									'value'   => true,
									'message' => __( 'This field is required', 'precisionqa' ),
								),
							),
						),
					),
					array(
						'element'    => 'button',
						'attributes' => array(
							'type'  => 'submit',
							'class' => '',
						),
						'settings'   => array(
							'button_style'     => 'default',
							'container_class'  => '',
							'help_message'     => '',
							'background_color' => '#409EFF',
							'button_size'      => 'md',
							'color'            => '#ffffff',
							'align'            => 'left',
							'btn_text'         => __( 'Submit', 'precisionqa' ),
						),
					),
				),
				'submitButton' => array(
					'settings' => array(
						'button_style' => 'default',
						'btn_text'     => __( 'Submit', 'precisionqa' ),
					),
				),
			),
		);

		if ( $include_recorder ) {
			// Insert the recorder just before the trailing button element.
			$button = array_pop( $schema['fields']['fields'] );
			$schema['fields']['fields'][] = PrecisionQA_Schema_GoDAM_Recorder::fluent_forms();
			$schema['fields']['fields'][] = $button;
		}

		return $schema;
	}
}

