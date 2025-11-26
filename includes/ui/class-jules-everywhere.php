<?php
/**
 * Jules Everywhere
 *
 * This class is responsible for injecting Jules's UI components into various parts of the admin.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Everywhere {
    /**
     * Jules_Everywhere constructor.
     */
    public function __construct() {
        add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_menu' ), 999 );
        add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor_assets' ) );
    }

    /**
     * Add the "Jules" menu to the admin bar.
     *
     * @param WP_Admin_Bar $wp_admin_bar The admin bar object.
     */
    public function add_admin_bar_menu( $wp_admin_bar ) {
        $args = array(
            'id'    => 'jules',
            'title' => 'Jules',
            'href'  => admin_url( 'admin.php?page=jules' ),
            'meta'  => array(
                'class' => 'jules-admin-bar-menu',
            ),
        );
        $wp_admin_bar->add_node( $args );
    }

    /**
     * Enqueue the editor assets.
     */
    public function enqueue_editor_assets() {
        wp_enqueue_script(
            'jules-editor',
            WP_ABILITIES_API_URL . 'assets/js/jules-editor.js',
            array( 'wp-data', 'wp-dom-ready', 'wp-edit-post' ),
            '1.0.0',
            true
        );
    }
}
