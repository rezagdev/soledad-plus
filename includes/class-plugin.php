<?php
/**
 * Minimal plugin bootstrap.
 *
 * @package LandingBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Boots the plugin once WordPress and Elementor are available.
 */
final class SP_Plugin {

	/**
	 * Single plugin instance.
	 *
	 * @var SP_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Returns the plugin instance.
	 *
	 * @return SP_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Hooks the plugin into WordPress.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'render_elementor_missing_notice' ) );
			return;
		}

		require_once SP_PLUGIN_DIR . 'includes/class-demo-manager.php';

		SP_Demo_Manager::instance();
	}

	/**
	 * Loads translations from the plugin languages directory.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'landing-builder',
			false,
			dirname( plugin_basename( SP_PLUGIN_FILE ) ) . '/languages'
		);
	}

	/**
	 * Shows an admin notice when Elementor is not active.
	 *
	 * @return void
	 */
	public function render_elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Landing Builder requires Elementor to be installed and active.', 'landing-builder' );
		echo '</p></div>';
	}
}


