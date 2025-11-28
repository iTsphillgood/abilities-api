<?php
/**
 * Bootstraps the Abilities API classes and global functions.
 *
 * This file is autoloaded by Composer when the package is installed via the
 * "files" autoload mechanism. It ensures the procedural functions defined in
 * `includes/abilities-api.php` are available without requiring namespaces.
 *
 * @package WordPress
 * @subpackage Abilities_API
 * @since 0.1.0
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	return; // Not in WordPress context
}

// Version of the plugin.
if ( ! defined( 'WP_ABILITIES_API_VERSION' ) ) {
	define( 'WP_ABILITIES_API_VERSION', '0.2.0' );
}

// Load core classes if they are not already defined (for non-Composer installs or direct includes).
if ( ! class_exists( 'WP_Ability' ) ) {
	require_once __DIR__ . '/abilities-api/class-wp-ability.php';
}
if ( ! class_exists( 'WP_Abilities_Registry' ) ) {
	require_once __DIR__ . '/abilities-api/class-wp-abilities-registry.php';
}

// Ensure procedural functions are available, too.
if ( ! function_exists( 'wp_register_ability' ) ) {
	require_once __DIR__ . '/abilities-api.php';
}

// Load REST API init class for plugin bootstrap.
if ( ! class_exists( 'WP_REST_Abilities_Init' ) ) {
	require_once __DIR__ . '/rest-api/class-wp-rest-abilities-init.php';

	// Initialize REST API routes when WordPress is available.
	if ( function_exists( 'add_action' ) ) {
		add_action( 'rest_api_init', array( 'WP_REST_Abilities_Init', 'register_routes' ) );
	}
}

// Load the Jules ability.
require_once __DIR__ . '/jules-ability.php';

// Load the context classes.
require_once __DIR__ . '/context/class-jules-user-context.php';
require_once __DIR__ . '/context/class-jules-site-context.php';
require_once __DIR__ . '/context/class-jules-memory.php';

// Instantiate the memory class.
$jules_memory = new Jules_Memory();

// Load the UI classes.
require_once __DIR__ . '/ui/class-jules-everywhere.php';
require_once __DIR__ . '/ui/class-jules-command-palette.php';

// Instantiate the UI classes.
new Jules_Everywhere();
new Jules_Command_Palette();

// Load the audit classes.
require_once __DIR__ . '/audits/class-jules-proactive-audits.php';

// Instantiate the audit classes.
new Jules_Proactive_Audits();

// Load the activity logger class.
require_once __DIR__ . '/context/class-jules-activity-logger.php';

// Instantiate the activity logger class.
new Jules_Activity_Logger( $jules_memory );

// Load the scan code ability class.
require_once __DIR__ . '/abilities/class-jules-scan-code-ability.php';

// Instantiate the scan code ability class.
new Jules_Scan_Code_Ability();

// Load the REST API controller.
require_once __DIR__ . '/rest-api/class-jules-rest-controller.php';

// Instantiate the REST API controller.
new Jules_REST_Controller();

// Load the semantic search ability class.
require_once __DIR__ . '/abilities/class-jules-semantic-search-ability.php';

// Instantiate the semantic search ability class.
new Jules_Semantic_Search_Ability();

// Load the skills loader class.
require_once __DIR__ . '/skills/class-jules-skills-loader.php';

// Instantiate the skills loader class.
$jules_skills_loader = new Jules_Skills_Loader();
