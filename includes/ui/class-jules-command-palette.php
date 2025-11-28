<?php
/**
 * Jules Command Palette
 *
 * This class is responsible for registering the new commands with the command palette.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Command_Palette {
    /**
     * Jules_Command_Palette constructor.
     */
    public function __construct() {
        add_action( 'admin_footer', array( $this, 'register_commands' ) );
    }

    /**
     * Register the "Jules" commands.
     */
    public function register_commands() {
        ?>
        <script>
            document.addEventListener( 'wp-command-palette-after-init', function () {
                wp.commands.register( {
                    name: 'jules:get-suggestion',
                    label: 'Jules: Get a suggestion',
                    icon: 'star-filled',
                    callback: () => {
                        window.location.href = '<?php echo admin_url( 'admin.php?page=jules' ); ?>';
                    },
                } );
            } );
        </script>
        <?php
    }
}
