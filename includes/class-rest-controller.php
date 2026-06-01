<?php
/**
 * REST API Controller
 *
 * Exposes the Form Seeder over the REST API so forms can be seeded headlessly
 * (e.g. from Playwright/CI) without driving the admin UI.
 *
 * Namespace: precisionqa/v1
 *   GET  /forms/plugins          List supported builders + active status.
 *   GET  /forms/exists           Check if a form with a title exists for a builder.
 *   POST /forms/ensure           Create a form if missing (idempotent).
 *   POST /forms/ensure-batch     Ensure multiple forms in one call.
 *
 * All routes require the `manage_options` capability.
 *
 * @package PrecisionQA
 * @since 0.0.2
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for the Form Seeder.
 *
 * @since 0.0.2
 */
class PrecisionQA_REST_Controller {

	/**
	 * Plugin instance.
	 *
	 * @var PrecisionQA
	 */
	private $plugin;

	/**
	 * REST namespace.
	 *
	 * @var string
	 */
	private $namespace = 'precisionqa/v1';

	/**
	 * Constructor.
	 *
	 * @param PrecisionQA $plugin Plugin instance.
	 */
	public function __construct( $plugin ) {
		$this->plugin = $plugin;
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Permission check for all routes.
	 *
	 * @return bool
	 */
	public function permission_check() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Register REST routes.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/forms/plugins',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'list_plugins' ),
				'permission_callback' => array( $this, 'permission_check' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/forms/exists',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'form_exists' ),
				'permission_callback' => array( $this, 'permission_check' ),
				'args'                => array(
					'builder' => array(
						'required' => true,
						'type'     => 'string',
					),
					'title'   => array(
						'required' => true,
						'type'     => 'string',
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/forms/ensure',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'ensure_form' ),
				'permission_callback' => array( $this, 'permission_check' ),
				'args'                => array(
					'builder' => array(
						'required' => true,
						'type'     => 'string',
					),
					'title'   => array(
						'required' => true,
						'type'     => 'string',
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/forms/ensure-batch',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'ensure_batch' ),
				'permission_callback' => array( $this, 'permission_check' ),
				'args'                => array(
					'forms' => array(
						'required' => true,
						'type'     => 'array',
					),
				),
			)
		);
	}

	/**
	 * Get the seeder, or a WP_Error if unavailable.
	 *
	 * @return PrecisionQA_Form_Seeder|WP_Error
	 */
	private function get_seeder() {
		if ( ! isset( $this->plugin->form_seeder ) || ! method_exists( $this->plugin->form_seeder, 'ensure_form' ) ) {
			return new WP_Error( 'seeder_unavailable', __( 'Form Seeder is not available.', 'precisionqa' ), array( 'status' => 500 ) );
		}
		return $this->plugin->form_seeder;
	}

	/**
	 * GET /forms/plugins
	 *
	 * @return WP_REST_Response
	 */
	public function list_plugins() {
		$seeder = $this->get_seeder();
		if ( is_wp_error( $seeder ) ) {
			return rest_ensure_response( $seeder );
		}

		$plugins  = $seeder->get_supported_plugins();
		$response = array();
		foreach ( $plugins as $slug => $data ) {
			$response[] = array(
				'slug'      => $slug,
				'name'      => $data['name'],
				'is_active' => (bool) $data['is_active'],
			);
		}

		return rest_ensure_response(
			array(
				'godam_active' => $seeder->is_godam_active(),
				'plugins'      => $response,
			)
		);
	}

	/**
	 * GET /forms/exists
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function form_exists( $request ) {
		$seeder = $this->get_seeder();
		if ( is_wp_error( $seeder ) ) {
			return rest_ensure_response( $seeder );
		}

		$builder = sanitize_key( $request->get_param( 'builder' ) );
		$title   = sanitize_text_field( $request->get_param( 'title' ) );
		$id      = $seeder->find_existing_form( $builder, $title );

		return rest_ensure_response(
			array(
				'builder' => $builder,
				'title'   => $title,
				'exists'  => (bool) $id,
				'id'      => $id ? (int) $id : 0,
			)
		);
	}

	/**
	 * POST /forms/ensure
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function ensure_form( $request ) {
		$seeder = $this->get_seeder();
		if ( is_wp_error( $seeder ) ) {
			return rest_ensure_response( $seeder );
		}

		$builder = sanitize_key( $request->get_param( 'builder' ) );
		$title   = sanitize_text_field( $request->get_param( 'title' ) );
		$result  = $seeder->ensure_form( $builder, $title );

		if ( is_wp_error( $result ) ) {
			$result->add_data( array( 'status' => 400 ) );
			return rest_ensure_response( $result );
		}

		return rest_ensure_response( $result );
	}

	/**
	 * POST /forms/ensure-batch
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function ensure_batch( $request ) {
		$seeder = $this->get_seeder();
		if ( is_wp_error( $seeder ) ) {
			return rest_ensure_response( $seeder );
		}

		$forms   = (array) $request->get_param( 'forms' );
		$results = array();

		foreach ( $forms as $form ) {
			if ( ! is_array( $form ) || empty( $form['builder'] ) || empty( $form['title'] ) ) {
				$results[] = array(
					'status'  => 'error',
					'message' => __( 'Each item requires a builder and title.', 'precisionqa' ),
				);
				continue;
			}

			$builder = sanitize_key( $form['builder'] );
			$title   = sanitize_text_field( $form['title'] );
			$result  = $seeder->ensure_form( $builder, $title );

			if ( is_wp_error( $result ) ) {
				$results[] = array(
					'status'  => 'error',
					'builder' => $builder,
					'title'   => $title,
					'message' => $result->get_error_message(),
				);
			} else {
				$results[] = $result;
			}
		}

		return rest_ensure_response( array( 'results' => $results ) );
	}
}
