<?php
/**
 * Jules REST Controller
 *
 * This class is responsible for registering the REST API endpoints and handling the requests.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_REST_Controller extends WP_REST_Controller {
    /**
     * The namespace of this controller's route.
     *
     * @var string
     */
    protected $namespace = 'jules/v1';

    /**
     * The base of this controller's route.
     *
     * @var string
     */
    protected $rest_base = 'scan-code';

    /**
     * Jules_REST_Controller constructor.
     */
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }

    /**
     * Register the routes for the objects of the controller.
     */
    public function register_routes() {
        register_rest_route(
            $this->namespace,
            '/' . $this->rest_base,
            array(
                array(
                    'methods'             => WP_REST_Server::CREATABLE,
                    'callback'            => array( $this, 'scan_code' ),
                    'permission_callback' => array( $this, 'scan_code_permissions_check' ),
                    'args'                => $this->get_scan_code_params(),
                ),
            )
        );
    }

    /**
     * Scan a block of code for common issues.
     *
     * @param WP_REST_Request $request The request object.
     * @return WP_REST_Response The response object.
     */
    public function scan_code( $request ) {
        $ability = wp_get_ability( 'jules/scan-code' );
        if ( ! $ability ) {
            return new WP_Error( 'jules_ability_not_found', 'The "jules/scan-code" ability was not found.', array( 'status' => 500 ) );
        }

        $result = $ability->execute( array( 'code' => $request['code'] ) );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        return new WP_REST_Response( $result, 200 );
    }

    /**
     * Check if a given request has access to scan code.
     *
     * @param WP_REST_Request $request The request object.
     * @return bool True if the request has access, false otherwise.
     */
    public function scan_code_permissions_check( $request ) {
        return current_user_can( 'edit_plugins' );
    }

    /**
     * Get the query params for the scan code endpoint.
     *
     * @return array The query params.
     */
    public function get_scan_code_params() {
        return array(
            'code' => array(
                'description' => 'The code to scan.',
                'type'        => 'string',
                'required'    => true,
            ),
        );
    }
}
