<?php
/**
 * Jules Ability
 *
 * This file contains the logic for the Jules AI assistant, including the
 * registration of the "jules/suggest" ability, the admin page, and the
 * suggestion engine.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

/**
 * Registers the "jules/suggest" ability.
 *
 * This action hook registers the "jules/suggest" ability with the Abilities API,
 * making it available to the WordPress environment.
 */
add_action(
	'abilities_api_init',
	function () {
		wp_register_ability(
			'jules/suggest',
			array(
				'label'               => 'Get a suggestion from Jules',
				'description'         => 'Provides a proactive suggestion for improving your site.',
				'execute_callback'    => 'jules_get_suggestion',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);
	}
);

/**
 * Renders the Jules admin page.
 *
 * This function is responsible for rendering the Jules admin page, which
 * displays the AI's suggestions and a to-do list.
 */
function jules_admin_page() {
	// Handle form submission.
	if ( isset( $_POST['jules_add_task'] ) && check_admin_referer( 'jules_add_task' ) ) {
		$new_task = sanitize_text_field( $_POST['jules_task'] );
		if ( ! empty( $new_task ) ) {
			$tasks   = get_option( 'jules_tasks', array() );
			$tasks[] = $new_task;
			update_option( 'jules_tasks', $tasks );
		}
	}

	// Display the suggestion.
	$ability = wp_get_ability( 'jules/suggest' );
	if ( $ability ) {
		$suggestion = $ability->execute();
		echo '<h1>' . esc_html( $suggestion ) . '</h1>';
	}

	// Display the to-do list.
	$tasks = get_option( 'jules_tasks', array() );
	echo '<h2>To-Do List</h2>';
	if ( empty( $tasks ) ) {
		echo '<p>You have no tasks.</p>';
	} else {
		echo '<ul>';
		foreach ( $tasks as $task ) {
			echo '<li>' . esc_html( $task ) . '</li>';
		}
		echo '</ul>';
	}

	// Display the add task form.
	?>
	<form method="post">
		<?php wp_nonce_field( 'jules_add_task' ); ?>
		<label for="jules_task">New Task:</label>
		<input type="text" id="jules_task" name="jules_task" />
		<input type="submit" name="jules_add_task" value="Add Task" />
	</form>
	<?php
}

/**
 * Returns a suggestion from Jules.
 *
 * This function is the core of the suggestion engine. It checks for various
 * conditions on the site and returns a suggestion based on what it finds.
 *
 * @return string A suggestion from Jules.
 */
function jules_get_suggestion() {
	$active_plugins = get_option( 'active_plugins' );
	$inactive_plugins = get_plugins();
	$inactive_plugin_count = count( $inactive_plugins ) - count( $active_plugins );

	if ( $inactive_plugin_count > 0 ) {
		return "You have {$inactive_plugin_count} inactive plugins. Consider deleting them to improve performance.";
	}

	return 'Your plugins are looking good!';
}

/**
 * Registers the Jules admin page.
 *
 * This action hook registers the Jules admin page with WordPress, making it
 * available in the admin menu.
 */
add_action(
	'admin_menu',
	function () {
		add_menu_page(
			'Jules',
			'Jules',
			'manage_options',
			'jules',
			'jules_admin_page',
			'dashicons-star-filled'
		);
	}
);
