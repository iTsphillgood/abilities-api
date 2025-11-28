<?php
/**
 * Jules Memory (Data API)
 *
 * This class provides a memory of past suggestions and user actions, and it
 * serves as the first implementation of the abstract Data API for the Jules
 * Data Nexus.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Memory {
    /**
     * The name of the custom database table for the "hot" tier.
     *
     * @var string
     */
    private $hot_table_name;

    /**
     * The path to the directory for the "cold" tier.
     *
     * @var string
     */
    private $cold_storage_path;

    /**
     * Jules_Memory constructor.
     */
    public function __construct() {
        global $wpdb;
        $this->hot_table_name = $wpdb->prefix . 'jules_memory';
        $this->cold_storage_path = WP_CONTENT_DIR . '/jules-memory';
    }

    /**
     * Create the custom database table for the "hot" tier.
     */
    public static function create_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'jules_memory';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
            user_id mediumint(9) NOT NULL,
            suggestion text NOT NULL,
            action text NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
     * Log a suggestion and action to the "hot" tier.
     *
     * @param string $suggestion The suggestion that was made.
     * @param string $action     The action the user took.
     */
    public function log( $suggestion, $action ) {
        global $wpdb;
        $wpdb->insert(
            $this->hot_table_name,
            array(
                'time'       => current_time( 'mysql' ),
                'user_id'    => get_current_user_id(),
                'suggestion' => $suggestion,
                'action'     => $action,
            )
        );
    }

    /**
     * Get the memory for a user from the "hot" tier.
     *
     * @param int $user_id The user ID.
     * @return array An array of memory entries.
     */
    public function get_hot_memory( $user_id ) {
        global $wpdb;
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $this->hot_table_name WHERE user_id = %d ORDER BY time DESC",
                $user_id
            )
        );
    }

    /**
     * Move old memory from the "hot" tier to the "cold" tier.
     */
    public function archive_hot_memory() {
        // This is a placeholder for the a more complex implementation.
    }

    /**
     * Get the memory for a user from the "cold" tier.
     *
     * @param int $user_id The user ID.
     * @return array An array of memory entries.
     */
    public function get_cold_memory( $user_id ) {
        // This is a placeholder for a more complex implementation.
        return array();
    }

    /**
     * Get the memory for a user from the "vector" tier.
     *
     * @param int $user_id The user ID.
     * @return array An array of memory entries.
     */
    public function get_vector_memory( $user_id ) {
        // This is a placeholder for a more complex implementation.
        return array();
    }
}
