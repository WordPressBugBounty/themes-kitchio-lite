<?php
/**
 * Theme Functions
 *
 * @author Jegstudio
 * @package kitchio-lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

defined( 'KITCHIO_LITE_VERSION' ) || define( 'KITCHIO_LITE_VERSION', '1.0.3' );
defined( 'KITCHIO_LITE_DIR' ) || define( 'KITCHIO_LITE_DIR', trailingslashit( get_template_directory() ) );

defined( 'GUTENVERSE_COMPANION_REQUIRED_VERSION' ) || define( 'GUTENVERSE_COMPANION_REQUIRED_VERSION', '2.1.0' );
defined( 'GUTENVERSE_LIBRARY_SERVER' ) || define( 'GUTENVERSE_LIBRARY_SERVER', 'https://gutenverse.com' );

require get_parent_theme_file_path( 'inc/autoload.php' );

Kitchio_Lite\Init::instance();
