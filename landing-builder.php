<?php
/**
 * Plugin Name:       Landing Builder
 * Description:       Modular landing page demos delivered as native Elementor widgets.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Landing Builder
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       landing-builder
 * Domain Path:       /languages
 *
 * @package LandingBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SP_VERSION', '1.0.0' );
define( 'SP_PLUGIN_FILE', __FILE__ );
define( 'SP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SP_PLUGIN_DIR . 'includes/class-menu-manager.php';
require_once SP_PLUGIN_DIR . 'includes/class-plugin.php';

add_action(
	'plugins_loaded',
	static function () {
		SP_Plugin::instance();
	},
	20
);
