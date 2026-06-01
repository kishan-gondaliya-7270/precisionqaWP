<?php
/**
 * Form Seeder Handler Class
 *
 * Handles creation of forms for various WordPress form plugins.
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Form Seeder handler for the plugin
 *
 * @since 0.0.2
 */
class PrecisionQA_Form_Seeder {

	/**
	 * Plugin instance
	 *
	 * @var PrecisionQA
	 */
	private $plugin;

	/**
	 * Supported form plugins with detection methods
	 *
	 * @var array
	 */
	private $supported_plugins = array();

	/**
	 * Constructor
	 *
	 * @param PrecisionQA $plugin Plugin instance.
	 */
	public function __construct( $plugin ) {
		$this->plugin = $plugin;
		$this->init_supported_plugins();
		$this->load_schemas();
	}

	/**
	 * Initialize supported plugins configuration
	 */
	private function init_supported_plugins() {
		$this->supported_plugins = array(
			'gravity_forms'  => array(
				'name'       => __( 'Gravity Forms', 'precisionqa' ),
				'slug'       => 'gravity_forms',
				'check'      => array( $this, 'is_gravity_forms_active' ),
				'create'     => array( $this, 'create_gravity_form' ),
				'plugin_url' => 'https://www.gravityforms.com/',
			),
			'wpforms'        => array(
				'name'       => __( 'WPForms', 'precisionqa' ),
				'slug'       => 'wpforms',
				'check'      => array( $this, 'is_wpforms_active' ),
				'create'     => array( $this, 'create_wpforms_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/wpforms-lite/',
			),
			'contact_form_7' => array(
				'name'       => __( 'Contact Form 7', 'precisionqa' ),
				'slug'       => 'contact_form_7',
				'check'      => array( $this, 'is_cf7_active' ),
				'create'     => array( $this, 'create_cf7_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/contact-form-7/',
			),
			'jetpack_forms'  => array(
				'name'       => __( 'Jetpack Forms', 'precisionqa' ),
				'slug'       => 'jetpack_forms',
				'check'      => array( $this, 'is_jetpack_forms_active' ),
				'create'     => array( $this, 'create_jetpack_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/jetpack/',
			),
			'ninja_forms'    => array(
				'name'       => __( 'Ninja Forms', 'precisionqa' ),
				'slug'       => 'ninja_forms',
				'check'      => array( $this, 'is_ninja_forms_active' ),
				'create'     => array( $this, 'create_ninja_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/ninja-forms/',
			),
			'forminator'     => array(
				'name'       => __( 'Forminator Forms', 'precisionqa' ),
				'slug'       => 'forminator',
				'check'      => array( $this, 'is_forminator_active' ),
				'create'     => array( $this, 'create_forminator_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/forminator/',
			),
			'fluent_forms'   => array(
				'name'       => __( 'Fluent Forms', 'precisionqa' ),
				'slug'       => 'fluent_forms',
				'check'      => array( $this, 'is_fluent_forms_active' ),
				'create'     => array( $this, 'create_fluent_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/fluentform/',
			),
			'metform'        => array(
				'name'       => __( 'MetForm', 'precisionqa' ),
				'slug'       => 'metform',
				'check'      => array( $this, 'is_metform_active' ),
				'create'     => array( $this, 'create_metform_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/metform/',
			),
			'sureforms'      => array(
				'name'       => __( 'SureForms', 'precisionqa' ),
				'slug'       => 'sureforms',
				'check'      => array( $this, 'is_sureforms_active' ),
				'create'     => array( $this, 'create_sureforms_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/sureforms/',
			),
			'everest_forms'  => array(
				'name'       => __( 'Everest Forms', 'precisionqa' ),
				'slug'       => 'everest_forms',
				'check'      => array( $this, 'is_everest_forms_active' ),
				'create'     => array( $this, 'create_everest_form' ),
				'plugin_url' => 'https://wordpress.org/plugins/everest-forms/',
			),
		);
	}

	/**
	 * Load form schemas
	 */
	private function load_schemas() {
		require_once PRECISIONQA_PLUGIN_DIR . 'includes/form-schemas/form-seeder-schemas.php';
	}

	/**
	 * Plugin slugs whose GoDAM recorder field can be seeded into the form.
	 *
	 * Mirrors GoDAM's form-builder integrations. CF7 and Jetpack have no recorder;
	 * Forminator and MetForm recorder support is upcoming and intentionally excluded.
	 *
	 * @var array
	 */
	private $recorder_supported = array(
		'gravity_forms',
		'wpforms',
		'ninja_forms',
		'fluent_forms',
		'sureforms',
		'everest_forms',
	);

	/**
	 * Whether the GoDAM plugin is active (its form integrations register the
	 * recorder field types/blocks). Without it, seeding a recorder field would
	 * produce an unsupported field.
	 *
	 * @return bool
	 */
	public function is_godam_active() {
		return defined( 'RTGODAM_VERSION' );
	}

	/**
	 * Whether to include the GoDAM recorder field for a given plugin.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return bool
	 */
	private function include_recorder( $plugin_slug ) {
		return in_array( $plugin_slug, $this->recorder_supported, true ) && $this->is_godam_active();
	}

	/**
	 * Get all supported plugins with their status
	 *
	 * @return array
	 */
	public function get_supported_plugins() {
		$plugins = array();
		foreach ( $this->supported_plugins as $key => $plugin ) {
			$plugins[ $key ] = array_merge(
				$plugin,
				array(
					'is_active' => call_user_func( $plugin['check'] ),
				)
			);
		}
		return $plugins;
	}

	/**
	 * Create form for specified plugin
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @param string $form_name   Form name provided by user.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	public function create_form( $plugin_slug, $form_name ) {
		// Sanitize inputs.
		$plugin_slug = sanitize_key( $plugin_slug );
		$form_name   = sanitize_text_field( $form_name );

		if ( empty( $form_name ) ) {
			return new WP_Error(
				'empty_form_name',
				__( 'Form name cannot be empty.', 'precisionqa' )
			);
		}

		if ( ! isset( $this->supported_plugins[ $plugin_slug ] ) ) {
			return new WP_Error(
				'invalid_plugin',
				__( 'Invalid form plugin specified.', 'precisionqa' )
			);
		}

		$plugin_config = $this->supported_plugins[ $plugin_slug ];

		// Check if plugin is active.
		if ( ! call_user_func( $plugin_config['check'] ) ) {
			return new WP_Error(
				'plugin_not_active',
				sprintf(
					/* translators: %s: Plugin name. */
					__( '%s is not installed or activated. Please install and activate the plugin first.', 'precisionqa' ),
					$plugin_config['name']
				)
			);
		}

		// Idempotency: return the existing form id if one with this title exists.
		$existing = $this->find_existing_form( $plugin_slug, $form_name );
		if ( $existing ) {
			return $existing;
		}

		// Create the form.
		try {
			$result = call_user_func( $plugin_config['create'], $form_name );
			return $result;
		} catch ( Exception $e ) {
			return new WP_Error(
				'form_creation_exception',
				sprintf(
					/* translators: %s: Error message. */
					__( 'Form creation failed: %s', 'precisionqa' ),
					$e->getMessage()
				)
			);
		}
	}

	/**
	 * Ensure a form exists, creating it only if missing (idempotent).
	 *
	 * Intended for headless/automation use (REST). Inactive plugins are reported
	 * as skipped rather than treated as a hard failure.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @param string $form_name   Form name/title.
	 * @return array|WP_Error { status: created|exists|skipped_inactive, id, plugin, title } or WP_Error.
	 */
	public function ensure_form( $plugin_slug, $form_name ) {
		$plugin_slug = sanitize_key( $plugin_slug );
		$form_name   = sanitize_text_field( $form_name );

		if ( empty( $form_name ) ) {
			return new WP_Error( 'empty_form_name', __( 'Form name cannot be empty.', 'precisionqa' ) );
		}

		if ( ! isset( $this->supported_plugins[ $plugin_slug ] ) ) {
			return new WP_Error( 'invalid_plugin', __( 'Invalid form plugin specified.', 'precisionqa' ) );
		}

		$plugin_config = $this->supported_plugins[ $plugin_slug ];

		// Inactive plugins are a soft skip (warning), consistent with the suite's policy.
		if ( ! call_user_func( $plugin_config['check'] ) ) {
			return array(
				'status'  => 'skipped_inactive',
				'id'      => 0,
				'plugin'  => $plugin_slug,
				'title'   => $form_name,
				'message' => sprintf(
					/* translators: %s: Plugin name. */
					__( '%s is not active; skipped.', 'precisionqa' ),
					$plugin_config['name']
				),
			);
		}

		$existing = $this->find_existing_form( $plugin_slug, $form_name );
		if ( $existing ) {
			return array(
				'status' => 'exists',
				'id'     => (int) $existing,
				'plugin' => $plugin_slug,
				'title'  => $form_name,
			);
		}

		$result = $this->create_form( $plugin_slug, $form_name );
		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return array(
			'status' => 'created',
			'id'     => (int) $result,
			'plugin' => $plugin_slug,
			'title'  => $form_name,
		);
	}

	/**
	 * Find an existing form id by exact title for a given plugin.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @param string $form_name   Form title.
	 * @return int|false Form id if found, false otherwise.
	 */
	public function find_existing_form( $plugin_slug, $form_name ) {
		switch ( $plugin_slug ) {
			case 'gravity_forms':
				if ( ! class_exists( 'GFAPI' ) ) {
					return false;
				}
				$forms = GFAPI::get_forms();
				foreach ( $forms as $form ) {
					if ( isset( $form['title'] ) && $form['title'] === $form_name ) {
						return (int) $form['id'];
					}
				}
				return false;

			case 'ninja_forms':
				if ( ! function_exists( 'Ninja_Forms' ) ) {
					return false;
				}
				$forms = Ninja_Forms()->form()->get_forms();
				foreach ( $forms as $form ) {
					if ( method_exists( $form, 'get_setting' ) && $form->get_setting( 'title' ) === $form_name ) {
						return (int) $form->get_id();
					}
				}
				return false;

			case 'fluent_forms':
				global $wpdb;
				$table = $wpdb->prefix . 'fluentform_forms';
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$id = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE title = %s LIMIT 1", $form_name ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				return $id ? (int) $id : false;

			default:
				$post_types = array(
					'wpforms'        => 'wpforms',
					'contact_form_7' => 'wpcf7_contact_form',
					'jetpack_forms'  => 'page',
					'forminator'     => 'forminator_forms',
					'metform'        => 'metform-form',
					'sureforms'      => 'sureforms_form',
					'everest_forms'  => 'everest_form',
				);
				if ( ! isset( $post_types[ $plugin_slug ] ) ) {
					return false;
				}
				return $this->get_post_id_by_title( $form_name, $post_types[ $plugin_slug ] );
		}
	}

	/**
	 * Get a post id by exact title and post type.
	 *
	 * @param string $title     Post title.
	 * @param string $post_type Post type slug.
	 * @return int|false
	 */
	private function get_post_id_by_title( $title, $post_type ) {
		$query = new WP_Query(
			array(
				'post_type'              => $post_type,
				'post_status'            => array( 'publish', 'draft', 'pending', 'private' ),
				'title'                  => $title,
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		return ! empty( $query->posts ) ? (int) $query->posts[0] : false;
	}

	// =========================================================================
	// Plugin Detection Methods
	// =========================================================================

	/**
	 * Check if Gravity Forms is active
	 *
	 * @return bool
	 */
	public function is_gravity_forms_active() {
		return class_exists( 'GFAPI' );
	}

	/**
	 * Check if WPForms is active
	 *
	 * @return bool
	 */
	public function is_wpforms_active() {
		return defined( 'WPFORMS_VERSION' ) || function_exists( 'wpforms' );
	}

	/**
	 * Check if Contact Form 7 is active
	 *
	 * @return bool
	 */
	public function is_cf7_active() {
		return defined( 'WPCF7_VERSION' ) || class_exists( 'WPCF7' );
	}

	/**
	 * Check if Jetpack Forms is active
	 *
	 * @return bool
	 */
	public function is_jetpack_forms_active() {
		// Jetpack forms work when Jetpack is active.
		return defined( 'JETPACK__VERSION' ) || class_exists( 'Jetpack' );
	}

	/**
	 * Check if Ninja Forms is active
	 *
	 * @return bool
	 */
	public function is_ninja_forms_active() {
		return defined( 'NF_PLUGIN_VERSION' ) || class_exists( 'Ninja_Forms' );
	}

	/**
	 * Check if Forminator is active
	 *
	 * @return bool
	 */
	public function is_forminator_active() {
		return defined( 'FORMINATOR_VERSION' ) || class_exists( 'Forminator' );
	}

	/**
	 * Check if Fluent Forms is active
	 *
	 * @return bool
	 */
	public function is_fluent_forms_active() {
		return defined( 'FLUENTFORM_VERSION' ) || defined( 'FLUENTFORM' );
	}

	/**
	 * Check if MetForm is active
	 *
	 * @return bool
	 */
	public function is_metform_active() {
		// MetForm defines these constants when active.
		return defined( 'METFORM_VERSION' ) || defined( 'JERADEV_METFORM_VERSION' ) || class_exists( 'MetForm\Plugin' ) || class_exists( 'MetForm_Core' );
	}

	/**
	 * Check if SureForms is active
	 *
	 * @return bool
	 */
	public function is_sureforms_active() {
		return defined( 'SRFM_VER' ) || defined( 'SRFM_FORMS_POST_TYPE' ) || post_type_exists( 'sureforms_form' );
	}

	/**
	 * Check if Everest Forms is active
	 *
	 * @return bool
	 */
	public function is_everest_forms_active() {
		return defined( 'EVF_VERSION' ) || class_exists( 'EverestForms' );
	}

	// =========================================================================
	// Form Creation Methods
	// =========================================================================

	/**
	 * Create Gravity Forms form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_gravity_form( $form_name ) {
		if ( ! class_exists( 'GFAPI' ) ) {
			return new WP_Error( 'gf_not_active', __( 'Gravity Forms is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_gravity_forms_schema( $form_name, $this->include_recorder( 'gravity_forms' ) );

		// Add button and confirmation if not set.
		if ( ! isset( $schema['button'] ) ) {
			$schema['button'] = array(
				'type' => 'text',
				'text' => __( 'Submit', 'precisionqa' ),
			);
		}

		$form_id = GFAPI::add_form( $schema );

		if ( is_wp_error( $form_id ) ) {
			return $form_id;
		}

		$this->log_form_creation( 'gravity_forms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create WPForms form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_wpforms_form( $form_name ) {
		// Check if wpforms function exists.
		if ( ! function_exists( 'wpforms' ) ) {
			return new WP_Error( 'wpforms_not_active', __( 'WPForms is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_wpforms_schema( $form_name, $this->include_recorder( 'wpforms' ) );

		// Use WPForms Builder class to create form.
		$form_data = array(
			'post_title'   => $form_name,
			'post_status'  => 'publish',
			'post_type'    => 'wpforms',
			'post_content' => '',
		);

		$form_id = wp_insert_post( $form_data );

		if ( is_wp_error( $form_id ) || ! $form_id ) {
			return new WP_Error( 'wpforms_creation_failed', __( 'Failed to create WPForms form.', 'precisionqa' ) );
		}

		// Update form ID in schema.
		$schema['id'] = $form_id;
		$schema['settings']['form_title'] = $form_name;

		// Save the form data.
		wp_update_post(
			array(
				'ID'           => $form_id,
				'post_content' => wp_json_encode( $schema ),
			)
		);

		$this->log_form_creation( 'wpforms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create Contact Form 7 form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_cf7_form( $form_name ) {
		if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
			return new WP_Error( 'cf7_not_active', __( 'Contact Form 7 is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_cf7_schema( $form_name );

		// Create a new contact form using CF7 API.
		$form = WPCF7_ContactForm::get_template(
			array(
				'title' => $form_name,
			)
		);

		// Set form properties.
		$properties = $form->get_properties();
		$properties['form']     = $schema['form'];
		$properties['mail']     = array_merge( $properties['mail'], $schema['mail'] );
		$properties['messages'] = array_merge( $properties['messages'], $schema['messages'] );

		$form->set_properties( $properties );
		$form->set_title( $form_name );

		// Save the form.
		$form_id = $form->save();

		if ( ! $form_id ) {
			return new WP_Error( 'cf7_creation_failed', __( 'Failed to create Contact Form 7 form.', 'precisionqa' ) );
		}

		$this->log_form_creation( 'contact_form_7', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create Jetpack form (creates a page with form block)
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID (page ID) on success, WP_Error on failure.
	 */
	private function create_jetpack_form( $form_name ) {
		$schema = PrecisionQA_Form_Seeder_Schemas::get_jetpack_schema( $form_name );

		// Create a page with Jetpack form block.
		$form_id = wp_insert_post(
			array(
				'post_title'   => $form_name,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $schema['content'],
			)
		);

		if ( is_wp_error( $form_id ) || ! $form_id ) {
			return new WP_Error( 'jetpack_creation_failed', __( 'Failed to create Jetpack form page.', 'precisionqa' ) );
		}

		$this->log_form_creation( 'jetpack_forms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create Ninja Forms form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_ninja_form( $form_name ) {
		if ( ! class_exists( 'Ninja_Forms' ) && ! function_exists( 'Ninja_Forms' ) ) {
			return new WP_Error( 'nf_not_active', __( 'Ninja Forms is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_ninja_forms_schema( $form_name, $this->include_recorder( 'ninja_forms' ) );

		// Create form using Ninja Forms API.
		$form = Ninja_Forms()->form()->get();
		$form->update_settings( $schema['settings'] );
		$form->save();

		$form_id = $form->get_id();

		if ( ! $form_id ) {
			return new WP_Error( 'nf_creation_failed', __( 'Failed to create Ninja Forms form.', 'precisionqa' ) );
		}

		// Add fields to the form.
		foreach ( $schema['fields'] as $field_data ) {
			$field = Ninja_Forms()->form( $form_id )->field()->get();
			$field->update_settings( $field_data );
			$field->save();
		}

		$this->log_form_creation( 'ninja_forms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create Forminator form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_forminator_form( $form_name ) {
		if ( ! class_exists( 'Forminator_API' ) ) {
			// Try to load Forminator API.
			if ( class_exists( 'Forminator' ) ) {
				// Forminator is active but API might not be loaded.
				return new WP_Error( 'forminator_api_missing', __( 'Forminator API is not available.', 'precisionqa' ) );
			}
			return new WP_Error( 'forminator_not_active', __( 'Forminator is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_forminator_schema( $form_name );

		// Create form using Forminator API.
		$form_id = Forminator_API::create_form( $form_name, $schema );

		if ( is_wp_error( $form_id ) ) {
			return $form_id;
		}

		if ( ! $form_id ) {
			return new WP_Error( 'forminator_creation_failed', __( 'Failed to create Forminator form.', 'precisionqa' ) );
		}

		$this->log_form_creation( 'forminator', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create Fluent Forms form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_fluent_form( $form_name ) {
		global $wpdb;

		if ( ! defined( 'FLUENTFORM_VERSION' ) && ! defined( 'FLUENTFORM' ) ) {
			return new WP_Error( 'ff_not_active', __( 'Fluent Forms is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_fluent_forms_schema( $form_name, $this->include_recorder( 'fluent_forms' ) );

		// Insert into Fluent Forms table.
		$table_name = $wpdb->prefix . 'fluentform_forms';

		// Check if table exists.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) );

		if ( ! $table_exists ) {
			return new WP_Error( 'ff_table_missing', __( 'Fluent Forms database table not found.', 'precisionqa' ) );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$result = $wpdb->insert(
			$table_name,
			array(
				'title'       => $form_name,
				'form_fields' => wp_json_encode( $schema['fields'] ),
				'status'      => 'published',
				'has_payment' => 0,
				'type'        => 'form',
				'created_by'  => get_current_user_id(),
				'created_at'  => current_time( 'mysql' ),
				'updated_at'  => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%d', '%s', '%d', '%s', '%s' )
		);

		if ( false === $result ) {
			return new WP_Error( 'ff_creation_failed', __( 'Failed to create Fluent Forms form.', 'precisionqa' ) );
		}

		$form_id = $wpdb->insert_id;
		$this->log_form_creation( 'fluent_forms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create MetForm form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_metform_form( $form_name ) {
		// Check multiple ways MetForm can be detected.
		if ( ! $this->is_metform_active() ) {
			return new WP_Error( 'metform_not_active', __( 'MetForm is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_metform_schema( $form_name );

		// MetForm uses custom post type 'metform-form' with an Elementor document body.
		$form_id = wp_insert_post(
			array(
				'post_title'  => $form_name,
				'post_status' => 'publish',
				'post_type'   => 'metform-form',
			)
		);

		if ( is_wp_error( $form_id ) || ! $form_id ) {
			return new WP_Error( 'metform_creation_failed', __( 'Failed to create MetForm form.', 'precisionqa' ) );
		}

		// Elementor document meta (MetForm forms are Elementor canvases).
		update_post_meta( $form_id, '_elementor_data', wp_slash( wp_json_encode( $schema['elementor_data'] ) ) );
		update_post_meta( $form_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $form_id, '_wp_page_template', 'elementor_canvas' );

		// MetForm settings meta.
		update_post_meta( $form_id, 'metform_form__form_setting', $schema['settings'] );

		$this->log_form_creation( 'metform', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create SureForms form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_sureforms_form( $form_name ) {
		if ( ! $this->is_sureforms_active() ) {
			return new WP_Error( 'sureforms_not_active', __( 'SureForms is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_sureforms_schema( $form_name, $this->include_recorder( 'sureforms' ) );

		// SureForms uses custom post type 'sureforms_form'.
		$form_id = wp_insert_post(
			array(
				'post_title'   => $form_name,
				'post_status'  => 'publish',
				'post_type'    => 'sureforms_form',
				'post_content' => $schema['content'],
			)
		);

		if ( is_wp_error( $form_id ) || ! $form_id ) {
			return new WP_Error( 'sureforms_creation_failed', __( 'Failed to create SureForms form.', 'precisionqa' ) );
		}

		// Set form settings meta.
		foreach ( $schema['meta'] as $key => $value ) {
			update_post_meta( $form_id, $key, $value );
		}

		$this->log_form_creation( 'sureforms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Create Everest Forms form
	 *
	 * @param string $form_name Form name.
	 * @return int|WP_Error Form ID on success, WP_Error on failure.
	 */
	private function create_everest_form( $form_name ) {
		if ( ! defined( 'EVF_VERSION' ) && ! class_exists( 'EverestForms' ) ) {
			return new WP_Error( 'evf_not_active', __( 'Everest Forms is not active.', 'precisionqa' ) );
		}

		$schema = PrecisionQA_Form_Seeder_Schemas::get_everest_forms_schema( $form_name, $this->include_recorder( 'everest_forms' ) );

		// Create Everest Forms post.
		$form_id = wp_insert_post(
			array(
				'post_title'   => $form_name,
				'post_status'  => 'publish',
				'post_type'    => 'everest_form',
				'post_content' => '',
			)
		);

		if ( is_wp_error( $form_id ) || ! $form_id ) {
			return new WP_Error( 'evf_creation_failed', __( 'Failed to create Everest Forms form.', 'precisionqa' ) );
		}

		// Update schema with form ID.
		$schema['id']                     = $form_id;
		$schema['settings']['form_title'] = $form_name;

		// Store form data using proper meta keys.
		update_post_meta( $form_id, 'evf_form_fields', $schema['fields'] );
		update_post_meta( $form_id, 'evf_form_settings', $schema['settings'] );

		// Also store as form_data for compatibility.
		$form_data = array(
			'id'       => $form_id,
			'fields'   => $schema['fields'],
			'settings' => $schema['settings'],
		);
		update_post_meta( $form_id, 'evf_form_data', $form_data );

		$this->log_form_creation( 'everest_forms', $form_id, $form_name );
		return $form_id;
	}

	/**
	 * Log form creation
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @param int    $form_id     Form ID.
	 * @param string $form_name   Form name.
	 */
	private function log_form_creation( $plugin_slug, $form_id, $form_name ) {
		$forms_created   = get_option( 'precisionqa_seeder_forms_created', array() );
		$forms_created[] = array(
			'plugin'    => $plugin_slug,
			'form_id'   => $form_id,
			'form_name' => $form_name,
			'created'   => current_time( 'mysql' ),
		);
		update_option( 'precisionqa_seeder_forms_created', $forms_created );

		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			error_log( sprintf( '[PrecisionQA Form Seeder] Created %s form "%s" with ID: %d', $plugin_slug, $form_name, $form_id ) );
		}
	}
}
