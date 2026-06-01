<?php
/**
 * Jetpack Forms Schema
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Jetpack Forms schema provider
 *
 * @since 0.0.2
 */
class PrecisionQA_Schema_Jetpack {

	/**
	 * Get form schema
	 *
	 * @param string $form_name Form name.
	 * @return array Form schema array.
	 */
	public static function get_schema( $form_name ) {
		$content  = '<!-- wp:jetpack/contact-form {"subject":"' . esc_attr( $form_name ) . '"} -->' . "\n";
		$content .= '<div class="wp-block-jetpack-contact-form">' . "\n";
		$content .= '<!-- wp:jetpack/field-name {"label":"' . esc_attr__( 'Name', 'precisionqa' ) . '","required":true} /-->' . "\n";
		$content .= '<!-- wp:jetpack/field-email {"label":"' . esc_attr__( 'Email', 'precisionqa' ) . '","required":true} /-->' . "\n";
		$content .= '<!-- wp:jetpack/field-telephone {"label":"' . esc_attr__( 'Phone', 'precisionqa' ) . '"} /-->' . "\n";
		$content .= '<!-- wp:jetpack/field-textarea {"label":"' . esc_attr__( 'Message', 'precisionqa' ) . '","required":true} /-->' . "\n";
		$content .= '<!-- wp:jetpack/button {"element":"button","text":"' . esc_attr__( 'Submit', 'precisionqa' ) . '"} /-->' . "\n";
		$content .= '</div>' . "\n";
		$content .= '<!-- /wp:jetpack/contact-form -->';

		return array(
			'content' => $content,
		);
	}
}

