<?php
/**
 * Jules User Context
 *
 * This class provides information about the current user.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_User_Context {
    /**
     * Get the current user's roles.
     *
     * @return array The user's roles.
     */
    public function get_user_roles() {
        $user = wp_get_current_user();
        return (array) $user->roles;
    }

    /**
     * Check if the current user has a specific capability.
     *
     * @param string $capability The capability to check.
     * @return bool True if the user has the capability, false otherwise.
     */
    public function has_capability( $capability ) {
        return current_user_can( $capability );
    }

    /**
     * Get the number of posts the current user has created.
     *
     * @return int The number of posts.
     */
    public function get_post_count() {
        $user = wp_get_current_user();
        if ( ! $user->ID ) {
            return 0;
        }
        return count_user_posts( $user->ID );
    }
}
