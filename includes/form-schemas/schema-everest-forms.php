<?php
/**
 * Everest Forms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Everest Forms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Everest_Forms {

	/**
	 * Get form schema
	 *
	 * @param string $form_name        Form name.
	 * @param bool   $include_recorder Whether to append the GoDAM recorder field.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name, $include_recorder = false ) {
		$schema = array(
			'id'       => 0,
			'fields'   => array(
				'0' => array(
					'1' => array(
						'id'       => '1',
						'type'     => 'first-name',
						'label'    => __( 'Name', 'precisionqa' ),
						'required' => '1',
						'size'     => 'medium',
					),
					'2' => array(
						'id'       => '2',
						'type'     => 'email',
						'label'    => __( 'Email', 'precisionqa' ),
						'required' => '1',
						'size'     => 'medium',
					),
					'3' => array(
						'id'       => '3',
						'type'     => 'phone',
						'label'    => __( 'Phone', 'precisionqa' ),
						'required' => '0',
						'size'     => 'medium',
					),
					'4' => array(
						'id'       => '4',
						'type'     => 'textarea',
						'label'    => __( 'Message', 'precisionqa' ),
						'required' => '1',
						'size'     => 'medium',
					),
				),
			),
			'settings' => array(
				'form_title'                         => $form_name,
				'form_disable_message'               => __( 'This form has been disabled.', 'precisionqa' ),
				'successful_form_submission_message' => __( 'Thank you for your submission!', 'precisionqa' ),
				'submission_message_scroll'          => '1',
				'redirect_to'                        => 'same',
				'submit_button_text'                 => __( 'Submit', 'precisionqa' ),
				'submit_button_processing_text'      => __( 'Processing...', 'precisionqa' ),
				'email'                              => array(
					'1' => array(
						'enable'        => '1',
						'email_to'      => '{admin_email}',
						'email_subject' => sprintf(
							/* translators: %s: Form name. */
							__( 'New submission from %s', 'precisionqa' ),
							$form_name
						),
						'email_message' => '{all_fields}',
					),
				),
			),
		);

		if ( $include_recorder ) {
			$schema['fields']['0']['5'] = PrecisionQA_Schema_GoDAM_Recorder::everest_forms( 5 );
		}

		return $schema;
	}
}

