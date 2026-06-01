<?php
/**
 * Form Seeder Schemas Loader
 *
 * Loads individual schema files for all supported form plugins.
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load individual schema files.
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-gravity-forms.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-wpforms.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-contact-form-7.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-jetpack.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-ninja-forms.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-forminator.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-fluent-forms.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-metform.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-sureforms.php';
require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/schema-everest-forms.php';

/**
 * Form Seeder Schemas class
 *
 * Provides a unified interface to get form schemas from individual schema providers.
 *
 * @since 0.0.2
 */
class PrecisionQA_Form_Seeder_Schemas {

	/**
	 * Get Gravity Forms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_gravity_forms_schema( $form_name ) {
		return PrecisionQA_Schema_Gravity_Forms::get_schema( $form_name );
	}

	/**
	 * Get WPForms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_wpforms_schema( $form_name ) {
		return PrecisionQA_Schema_WPForms::get_schema( $form_name );
	}

	/**
	 * Get Contact Form 7 schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_cf7_schema( $form_name ) {
		return PrecisionQA_Schema_Contact_Form_7::get_schema( $form_name );
	}

	/**
	 * Get Jetpack Forms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_jetpack_schema( $form_name ) {
		return PrecisionQA_Schema_Jetpack::get_schema( $form_name );
	}

	/**
	 * Get Ninja Forms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_ninja_forms_schema( $form_name ) {
		return PrecisionQA_Schema_Ninja_Forms::get_schema( $form_name );
	}

	/**
	 * Get Forminator schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_forminator_schema( $form_name ) {
		return PrecisionQA_Schema_Forminator::get_schema( $form_name );
	}

	/**
	 * Get Fluent Forms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_fluent_forms_schema( $form_name ) {
		return PrecisionQA_Schema_Fluent_Forms::get_schema( $form_name );
	}

	/**
	 * Get MetForm schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_metform_schema( $form_name ) {
		return PrecisionQA_Schema_MetForm::get_schema( $form_name );
	}

	/**
	 * Get SureForms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_sureforms_schema( $form_name ) {
		return PrecisionQA_Schema_SureForms::get_schema( $form_name );
	}

	/**
	 * Get Everest Forms schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_everest_forms_schema( $form_name ) {
		return PrecisionQA_Schema_Everest_Forms::get_schema( $form_name );
	}
}
