<?php
/**
 * Jules Skills Loader
 *
 * This class is responsible for loading and parsing the Skills.
 *
 * @package     abilities-api
 * @author      WordPress.org Contributors
 * @copyright   2024 Plugin Contributors
 * @license     GPL-2.0-or-later
 */

class Jules_Skills_Loader {
    /**
     * Get all the registered Skills.
     *
     * @return array An array of Skill objects.
     */
    public function get_skills() {
        $skills = array();
        $skills_dir = WP_ABILITIES_API_DIR . 'skills';

        if ( ! is_dir( $skills_dir ) ) {
            return $skills;
        }

        $skill_dirs = new DirectoryIterator( $skills_dir );

        foreach ( $skill_dirs as $skill_dir ) {
            if ( $skill_dir->isDir() && ! $skill_dir->isDot() ) {
                $skill_file = $skill_dir->getPathname() . '/skill.json';
                if ( file_exists( $skill_file ) ) {
                    $skill_data = json_decode( file_get_contents( $skill_file ), true );
                    if ( $skill_data ) {
                        $skills[ $skill_dir->getBasename() ] = $skill_data;
                    }
                }
            }
        }

        return $skills;
    }
}
