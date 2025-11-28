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
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    /**
     * Add the "Jules" menu to the admin bar.
     *
     * @param WP_Admin_Bar $wp_admin_bar The admin bar object.
     */
    public function add_admin_bar_menu( $wp_admin_bar ) {
        $args = array(
            'id'    => 'jules-admin-bar-menu',
            'title' => 'Jules',
            'href'  => '#',
            'meta'  => array(
                'class' => 'jules-admin-bar-menu',
            ),
        );
        $wp_admin_bar->add_node( $args );

        // Add the modal HTML to the footer.
        add_action( 'admin_footer', array( $this, 'add_modal_html' ) );
        add_action( 'admin_footer-plugin-editor.php', array( $this, 'add_plugin_editor_modal_html' ) );
    }

    /**
     * Add the modal HTML to the footer.
     */
    public function add_modal_html() {
        ?>
        <div id="jules-modal" class="jules-modal">
            <div class="jules-modal-content">
                <span class="jules-modal-close">&times;</span>
                <h2>Jules</h2>
                <p><?php echo esc_html( jules_get_suggestion() ); ?></p>
            </div>
        </div>
        <?php
    }


    /**
     * Enqueue the assets.
     */
    public function enqueue_assets( $hook ) {
        wp_enqueue_style(
            'jules-admin',
            WP_ABILITIES_API_URL . 'assets/css/jules-admin.css',
            array(),
            '1.0.0'
        );

        wp_enqueue_script(
            'jules-admin',
            WP_ABILITIES_API_URL . 'assets/js/jules-admin.js',
            array( 'wp-dom-ready' ),
            '1.0.0',
            true
        );

        if ( 'plugin-editor.php' === $hook ) {
            wp_enqueue_script(
                'jules-plugin-editor',
                WP_ABILITIES_API_URL . 'assets/js/jules-plugin-editor.js',
                array( 'wp-dom-ready', 'wp-element' ),
                '1.0.0',
                true
            );
        }
    }

    /**
     * Add the plugin editor modal HTML to the footer.
     */
    public function add_plugin_editor_modal_html() {
        ?>
        <div id="jules-plugin-editor-modal" class="jules-modal">
            <div class="jules-modal-content">
                <span class="jules-modal-close">&times;</span>
                <h2>Jules</h2>
                <p>Would you like me to analyze this code for security issues?</p>
                <button id="jules-scan-code-button">Scan Code</button>
                <div id="jules-scan-results"></div>
            </div>
        </div>
        <?php
    }
}
