<?php
/**
 * WPForms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WPForms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_WPForms {

	/**
	 * Get form schema
	 *
	 * @param string $form_name        Form name.
	 * @param bool   $include_recorder Whether to append the GoDAM recorder field.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name, $include_recorder = false ) {
		$schema = array(
			'id'       => 0, // Will be updated after insert.
			'field_id' => 5,
			'settings' => array(
				'form_title'             => $form_name,
				'form_desc'              => '',
				'submit_text'            => __( 'Submit', 'precisionqa' ),
				'submit_text_processing' => __( 'Sending...', 'precisionqa' ),
				'anti_spam'              => '1',
				'notification_enable'    => '1',
				'notifications'          => array(
					'1' => array(
						'email'          => '{admin_email}',
						'subject'        => sprintf(
							/* translators: %s: Form name. */
							__( 'New Entry: %s', 'precisionqa' ),
							$form_name
						),
						'sender_name'    => '{field_id="1"}',
						'sender_address' => '{admin_email}',
						'replyto'        => '{field_id="2"}',
						'message'        => '{all_fields}',
					),
				),
				'confirmations'          => array(
					'1' => array(
						'type'           => 'message',
						'message'        => __( 'Thank you for your submission!', 'precisionqa' ),
						'message_scroll' => '1',
					),
				),
			),
			'fields'   => array(
				'1' => array(
					'id'       => '1',
					'type'     => 'text',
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
					'type'     => 'text',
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
		);

		if ( $include_recorder ) {
			$recorder                            = PrecisionQA_Schema_GoDAM_Recorder::wpforms( 5 );
			$schema['fields']['5']               = $recorder;
			$schema['field_id']                  = 6;
		}

		return $schema;
	}
}
