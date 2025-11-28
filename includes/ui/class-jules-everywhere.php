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
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_plugin_editor_assets' ) );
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
            'href'  => '#',
            'meta'  => array(
                'class' => 'jules-admin-bar-menu',
                'onclick' => 'document.getElementById("jules-modal").style.display = "block";',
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
        <div id="jules-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
            <div style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%;">
                <span onclick="document.getElementById('jules-modal').style.display = 'none';" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                <h2>Jules</h2>
                <p><?php echo esc_html( jules_get_suggestion() ); ?></p>
            </div>
        </div>
        <?php
    }


    /**
     * Enqueue the plugin editor assets.
     */
    public function enqueue_plugin_editor_assets( $hook ) {
        if ( 'plugin-editor.php' !== $hook ) {
            return;
        }

        wp_enqueue_script(
            'jules-plugin-editor',
            WP_ABILITIES_API_URL . 'assets/js/jules-plugin-editor.js',
            array( 'wp-dom-ready', 'wp-element' ),
            '1.0.0',
            true
        );
    }

    /**
     * Add the plugin editor modal HTML to the footer.
     */
    public function add_plugin_editor_modal_html() {
        ?>
        <div id="jules-plugin-editor-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
            <div style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%;">
                <span onclick="document.getElementById('jules-plugin-editor-modal').style.display = 'none';" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                <h2>Jules</h2>
                <p>Would you like me to analyze this code for security issues?</p>
                <button onclick="julesScanCode();">Scan Code</button>
                <div id="jules-scan-results" style="margin-top: 20px; padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9;"></div>
            </div>
        </div>
        <?php
    }
}
