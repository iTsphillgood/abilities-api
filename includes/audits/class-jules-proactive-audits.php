<?php
/**
 * Jules Proactive Audits
 *
 * This class is responsible for listening for specific events and triggering the appropriate audits.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Proactive_Audits {
    /**
     * Jules_Proactive_Audits constructor.
     */
    public function __construct() {
        add_action( 'activated_plugin', array( $this, 'check_for_woocommerce' ), 10, 2 );
    }

    /**
     * Check if WooCommerce has been activated.
     *
     * @param string $plugin The path to the plugin file.
     * @param bool   $network_wide Whether the plugin was activated network-wide.
     */
    public function check_for_woocommerce( $plugin, $network_wide ) {
        if ( 'woocommerce/woocommerce.php' === $plugin ) {
            // Trigger the WooCommerce audit.
            $this->trigger_woocommerce_audit();
        }
    }

    /**
     * Trigger the WooCommerce audit.
     */
    private function trigger_woocommerce_audit() {
        // In a real implementation, this would trigger a new "jules/audit-woocommerce" ability.
        // For now, we'll just log a message to the error log.
        error_log( 'Jules: WooCommerce detected! Triggering a WooCommerce audit.' );
    }
}
