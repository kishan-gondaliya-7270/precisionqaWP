<?php
/**
 * GoDAM Recorder Field Definitions
 *
 * Single source of truth for the GoDAM "recorder" field as it must be expressed
 * inside each supported form builder's schema. Identifiers below are derived from
 * the GoDAM plugin source (form-builder integrations) and must stay in sync with it.
 *
 * Recorder/audio support matrix (per GoDAM):
 *   Gravity Forms  - recorder + audio   (GF field type "godam_record")
 *   WPForms        - recorder + audio   (field type "godam_record")
 *   Ninja Forms    - recorder + audio   (field type "godam_recorder")
 *   Fluent Forms   - recorder           (element "godam-recorder-field", no audio toggle)
 *   SureForms      - recorder + audio   (block "godam/srfm-recorder")
 *   Everest Forms  - recorder + audio   (field type "godam_record")
 *   Contact Form 7 / Jetpack            - no recorder
 *   Forminator / MetForm                - recorder upcoming (not seeded yet)
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * GoDAM recorder field schema provider.
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_GoDAM_Recorder {

	/**
	 * Default record button label.
	 *
	 * @return string
	 */
	private static function button_text() {
		return __( 'Record', 'precisionqa' );
	}

	/**
	 * Gravity Forms recorder field (type: godam_record).
	 *
	 * @param int $id Field id to assign.
	 * @return array GF field definition.
	 */
	public static function gravity_forms( $id ) {
		return array(
			'type'                    => 'godam_record',
			'id'                      => $id,
			'label'                   => __( 'Record Video', 'precisionqa' ),
			'isRequired'              => false,
			'godamVideoFileSelectors' => array( 'file_input', 'webcam', 'screen_capture', 'audio' ),
			'godamMaxDuration'        => '',
			'godamVideoSync'          => 'on',
		);
	}

	/**
	 * WPForms recorder field (type: godam_record).
	 *
	 * @param int $id Field id to assign.
	 * @return array WPForms field definition (keyed by id by caller).
	 */
	public static function wpforms( $id ) {
		return array(
			'id'                            => (string) $id,
			'type'                          => 'godam_record',
			'label'                         => __( 'Record Video', 'precisionqa' ),
			'required'                      => '0',
			'size'                          => 'medium',
			'max_file_size'                 => '',
			'file-selector_file_input'      => '1',
			'file-selector_webcam'          => '1',
			'file-selector_screen_capture'  => '1',
			'file-selector_audio'           => '1',
		);
	}

	/**
	 * Ninja Forms recorder field (type: godam_recorder).
	 *
	 * @param int $order Field order.
	 * @return array Ninja Forms field definition.
	 */
	public static function ninja_forms( $order ) {
		return array(
			'type'                          => 'godam_recorder',
			'label'                         => __( 'Record Video', 'precisionqa' ),
			'key'                           => 'godam_recorder',
			'label_pos'                     => 'above',
			'required'                      => 0,
			'order'                         => $order,
			'record_button_text'           => __( 'Record Video', 'precisionqa' ),
			'max_file_size'                 => '',
			'file_selector-local'           => 0,
			'file_selector-webcam'          => 1,
			'file_selector-screen_capture'  => 1,
			'file_selector-audio'           => 1,
		);
	}

	/**
	 * Fluent Forms recorder field (element: godam-recorder-field).
	 *
	 * @return array Fluent Forms field definition.
	 */
	public static function fluent_forms() {
		return array(
			'element'    => 'godam-recorder-field',
			'attributes' => array(
				'name'  => 'godam-recorder-field',
				'value' => '',
				'type'  => 'file',
			),
			'settings'   => array(
				'container_class'  => '',
				'label'            => __( 'Record Video', 'precisionqa' ),
				'help_message'     => '',
				'btn_text'         => self::button_text(),
				'file_selector'    => array( 'screen_capture', 'webcam' ),
				'label_placement'  => '',
				'validation_rules' => array(
					'required' => array(
						'value'   => false,
						'message' => __( 'This field is required', 'precisionqa' ),
					),
				),
			),
		);
	}

	/**
	 * SureForms recorder block markup (block: godam/srfm-recorder).
	 *
	 * @param string $block_id Unique 8-char block id.
	 * @return string Gutenberg block comment markup.
	 */
	public static function sureforms( $block_id ) {
		$attrs = array(
			'block_id'     => $block_id,
			'label'        => __( 'Record Video', 'precisionqa' ),
			'required'     => false,
			'fileSelector' => array( 'screen_capture', 'webcam', 'audio' ),
			'formId'       => 0,
		);

		return '<!-- wp:godam/srfm-recorder ' . wp_json_encode( $attrs ) . ' /-->';
	}

	/**
	 * Everest Forms recorder field (type: godam_record).
	 *
	 * @param int $id Field id to assign.
	 * @return array Everest Forms field definition.
	 */
	public static function everest_forms( $id ) {
		return array(
			'id'                            => (string) $id,
			'type'                          => 'godam_record',
			'label'                         => __( 'Record Video', 'precisionqa' ),
			'required'                      => '0',
			'size'                          => 'medium',
			'file-selector_file_input'      => '1',
			'file-selector_webcam'          => '1',
			'file-selector_screen_capture'  => '1',
			'file-selector_audio'           => '1',
		);
	}
}
