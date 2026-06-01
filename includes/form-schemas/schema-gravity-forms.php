<?php
/**
 * Gravity Forms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gravity Forms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Gravity_Forms {

	/**
	 * Get form schema
	 *
	 * Field ids are deliberately fixed (Name = 1, Email = 5) so the rendered
	 * inputs are stable for automation. Only Name and Email are required; the
	 * paragraph and recorder fields are optional so the form submits without them.
	 *
	 * @param string $form_name        Form name.
	 * @param bool   $include_recorder Whether to append the GoDAM recorder field.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name, $include_recorder = false ) {
		$fields = array(
			array(
				'type'       => 'text',
				'label'      => __( 'Name', 'precisionqa' ),
				'id'         => 1,
				'isRequired' => true,
				'adminLabel' => 'name',
			),
			array(
				'type'       => 'email',
				'label'      => __( 'Email', 'precisionqa' ),
				'id'         => 5,
				'isRequired' => true,
				'adminLabel' => 'email',
			),
			array(
				'type'       => 'textarea',
				'label'      => __( 'Message', 'precisionqa' ),
				'id'         => 2,
				'isRequired' => false,
				'adminLabel' => 'message',
			),
		);

		if ( $include_recorder ) {
			$fields[] = PrecisionQA_Schema_GoDAM_Recorder::gravity_forms( 6 );
		}

		return array(
			'title'         => $form_name,
			'description'   => sprintf(
				/* translators: %s: Form name. */
				__( 'Contact form created by PrecisionQA Form Seeder: %s', 'precisionqa' ),
				$form_name
			),
			'fields'        => $fields,
			'button'        => array(
				'type' => 'text',
				'text' => __( 'Submit', 'precisionqa' ),
			),
			'confirmations' => array(
				'default' => array(
					'id'        => 'default',
					'name'      => __( 'Default Confirmation', 'precisionqa' ),
					'isDefault' => true,
					'type'      => 'message',
					'message'   => __( 'Thank you for your submission!', 'precisionqa' ),
				),
			),
		);
	}
}

