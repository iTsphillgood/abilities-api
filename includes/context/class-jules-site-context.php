<?php
/**
 * Jules Site Context
 *
 * This class provides information about the site's configuration and content.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Site_Context {
    /**
     * Get the active theme's name.
     *
     * @return string The theme name.
     */
    public function get_theme_name() {
        $theme = wp_get_theme();
        return $theme->get( 'Name' );
    }

    /**
     * Get a list of active plugins.
     *
     * @return array A list of active plugin names.
     */
    public function get_active_plugins() {
        $active_plugins = get_option( 'active_plugins' );
        $plugins = get_plugins();
        $active_plugin_names = [];
        foreach ( $active_plugins as $plugin ) {
            if ( isset( $plugins[ $plugin ] ) ) {
                $active_plugin_names[] = $plugins[ $plugin ]['Name'];
            }
        }
        return $active_plugin_names;
    }

    /**
     * Get the site's tagline.
     *
     * @return string The site tagline.
     */
    public function get_tagline() {
        return get_bloginfo( 'description' );
    }

    /**
     * Get the site's post categories.
     *
     * @return array A list of category names.
     */
    public function get_post_categories() {
        $categories = get_categories();
        $category_names = [];
        foreach ( $categories as $category ) {
            $category_names[] = $category->name;
        }
        return $category_names;
    }

    /**
     * Get a list of major active plugins.
     *
     * @return array A list of major active plugin names.
     */
    public function get_major_plugins() {
        $major_plugins = array(
            'woocommerce/woocommerce.php' => 'WooCommerce',
            'wordpress-seo/wp-seo.php'    => 'Yoast SEO',
        );

        $active_plugins = get_option( 'active_plugins' );
        $major_active_plugins = [];

        foreach ( $major_plugins as $plugin => $name ) {
            if ( in_array( $plugin, $active_plugins, true ) ) {
                $major_active_plugins[] = $name;
            }
        }

        return $major_active_plugins;
    }
}
