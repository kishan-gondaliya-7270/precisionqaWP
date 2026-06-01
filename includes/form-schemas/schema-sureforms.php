<?php
/**
 * SureForms Schema
 *
 * Uses the real SureForms block namespace (srfm/*), CPT `sureforms_form`, and
 * `_srfm_*` post meta. Field blocks require a unique `block_id` per block.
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
	 * Generate a unique 8-char block id (matches SureForms' own format).
	 *
	 * @return string
	 */
	private static function block_id() {
		return bin2hex( random_bytes( 4 ) );
	}

	/**
	 * Get form schema
	 *
	 * @param string $form_name        Form name.
	 * @param bool   $include_recorder Whether to append the GoDAM recorder block.
	 * @return array Form schema array ( content + meta ).
	 */
	public static function get_schema( $form_name, $include_recorder = false ) {
		$name_attrs = array(
			'block_id' => self::block_id(),
			'label'    => __( 'Name', 'precisionqa' ),
			'required' => true,
			'slug'     => 'name',
			'formId'   => 0,
		);
		$email_attrs = array(
			'block_id' => self::block_id(),
			'label'    => __( 'Email', 'precisionqa' ),
			'required' => true,
			'slug'     => 'email',
			'formId'   => 0,
		);
		$message_attrs = array(
			'block_id' => self::block_id(),
			'label'    => __( 'Message', 'precisionqa' ),
			'required' => false,
			'slug'     => 'message',
			'formId'   => 0,
		);

		$content  = '<!-- wp:srfm/input ' . wp_json_encode( $name_attrs ) . ' /-->' . "\n";
		$content .= '<!-- wp:srfm/email ' . wp_json_encode( $email_attrs ) . ' /-->' . "\n";
		$content .= '<!-- wp:srfm/textarea ' . wp_json_encode( $message_attrs ) . ' /-->';

		if ( $include_recorder ) {
			$content .= "\n" . PrecisionQA_Schema_GoDAM_Recorder::sureforms( self::block_id() );
		}

		return array(
			'content' => $content,
			'meta'    => array(
				'_srfm_submit_button_text'       => __( 'Submit', 'precisionqa' ),
				'_srfm_submit_type'              => 'message',
				'_srfm_is_inline_button'         => false,
				'_srfm_use_label_as_placeholder' => false,
				'_srfm_single_page_form_title'   => 1,
				'_srfm_form_recaptcha'           => 'none',
				'_srfm_form_confirmation'        => array(
					array(
						'confirmation_type' => 'same page',
						'message'           => __( 'Thank you for your submission!', 'precisionqa' ),
						'page_url'          => '',
						'custom_url'        => '',
					),
				),
				'_srfm_email_notification'       => array(
					array(
						'id'             => 1,
						'status'         => true,
						'is_raw_format'  => false,
						'name'           => __( 'Admin Notification', 'precisionqa' ),
						'email_to'       => '{admin_email}',
						'subject'        => sprintf(
							/* translators: %s: Form name. */
							__( 'New submission from %s', 'precisionqa' ),
							$form_name
						),
						'email_body'     => '{all_data}',
					),
				),
			),
		);
	}
}
