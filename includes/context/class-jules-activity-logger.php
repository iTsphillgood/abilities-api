<?php
/**
 * Jules Activity Logger
 *
 * This class is responsible for logging user activity to the database.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Activity_Logger {
    /**
     * The Jules_Memory instance.
     *
     * @var Jules_Memory
     */
    private $memory;

    /**
     * Jules_Activity_Logger constructor.
     *
     * @param Jules_Memory $memory The Jules_Memory instance.
     */
    public function __construct( Jules_Memory $memory ) {
        $this->memory = $memory;
        add_action( 'save_post', array( $this, 'log_post_save' ), 10, 3 );
        add_action( 'activated_plugin', array( $this, 'log_plugin_activation' ), 10, 2 );
    }

    /**
     * Log a post save event.
     *
     * @param int     $post_id The post ID.
     * @param WP_Post $post    The post object.
     * @param bool    $update  Whether this is an update.
     */
    public function log_post_save( $post_id, $post, $update ) {
        if ( wp_is_post_revision( $post_id ) ) {
            return;
        }

        $action = $update ? 'updated' : 'created';
        $suggestion = "User {$action} a post: {$post->post_title}";

        $this->memory->log( $suggestion, $action );
    }

    /**
     * Log a plugin activation event.
     *
     * @param string $plugin       The path to the plugin file.
     * @param bool   $network_wide Whether the plugin was activated network-wide.
     */
    public function log_plugin_activation( $plugin, $network_wide ) {
        $plugin_data = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin );
        $suggestion = "User activated a plugin: {$plugin_data['Name']}";

        $this->memory->log( $suggestion, 'activated_plugin' );
    }
}
