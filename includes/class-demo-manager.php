<?php
/**
 * Demo discovery, manifest validation, Elementor registration and demo assets.
 *
 * @package LandingBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Discovers demo directories and registers everything declared in their manifests.
 */
final class SP_Demo_Manager {

	/**
	 * Directory containing the demo folders, relative to the plugin root.
	 */
	const DEMOS_DIR = 'demos';

	/**
	 * Shared instance.
	 *
	 * @var SP_Demo_Manager|null
	 */
	private static $instance = null;

	/**
	 * Validated demo definitions keyed by demo id.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private $demos = array();

	/**
	 * Whether demo discovery has already run.
	 *
	 * @var bool
	 */
	private $discovered = false;

	/**
	 * Returns the manager instance.
	 *
	 * @return SP_Demo_Manager
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Discovers demos and attaches Elementor/WordPress hooks.
	 */
	private function __construct() {
		$this->discover_demos();

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_categories' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 1 );
	}

	/**
	 * Scans the demos directory and loads every valid manifest.
	 *
	 * @return void
	 */
	private function discover_demos() {
		if ( $this->discovered ) {
			return;
		}

		$this->discovered = true;

		$demos_path = SP_PLUGIN_DIR . self::DEMOS_DIR;

		if ( ! is_dir( $demos_path ) || ! is_readable( $demos_path ) ) {
			return;
		}

		$entries = scandir( $demos_path );

		if ( false === $entries ) {
			return;
		}

		foreach ( $entries as $entry ) {
			if ( ! preg_match( '/^demo-(0[1-9]|1[0-9]|20)$/', $entry ) ) {
				continue;
			}

			$demo = $this->load_manifest( $entry, $demos_path . '/' . $entry );

			if ( null !== $demo ) {
				$this->demos[ $demo['id'] ] = $demo;
			}
		}

		ksort( $this->demos );
	}

	/**
	 * Loads, validates and normalizes a demo manifest.
	 *
	 * @param string $demo_id  Demo directory name, e.g. demo-01.
	 * @param string $demo_dir Absolute path to the demo directory.
	 * @return array<string, mixed>|null
	 */
	private function load_manifest( $demo_id, $demo_dir ) {
		$demo_dir = realpath( $demo_dir );

		if ( false === $demo_dir || ! is_dir( $demo_dir ) ) {
			return null;
		}

		$manifest_file = realpath( $demo_dir . '/manifest.php' );

		if (
			false === $manifest_file ||
			! is_file( $manifest_file ) ||
			! is_readable( $manifest_file ) ||
			dirname( $manifest_file ) !== $demo_dir
		) {
			return null;
		}

		$manifest = require $manifest_file;

		if ( ! is_array( $manifest ) ) {
			return null;
		}

		foreach ( array( 'id', 'name', 'category', 'widgets' ) as $required_key ) {
			if ( ! array_key_exists( $required_key, $manifest ) ) {
				return null;
			}
		}

		if ( ! is_string( $manifest['id'] ) || $manifest['id'] !== $demo_id ) {
			return null;
		}

		if ( ! is_string( $manifest['name'] ) || '' === trim( $manifest['name'] ) ) {
			return null;
		}

//		$expected_category = 'sp_' . str_replace( '-', '_', $demo_id );
//
//		if ( ! is_string( $manifest['category'] ) || $manifest['category'] !== $expected_category ) {
//			return null;
//		}


//		if ( ! is_array( $manifest['widgets'] ) || array_values( $manifest['widgets'] ) !== $manifest['widgets'] ) {
//			return null;
//		}

		$widgets        = array();
		$seen_classes   = array();
		$seen_files     = array();
//		$class_prefix   = 'SP_Demo_' . substr( $demo_id, 5, 2 ) . '_';

		foreach ( $manifest['widgets'] as $widget ) {
			if ( ! is_array( $widget ) || ! isset( $widget['file'], $widget['class'] ) ) {
				continue;
			}

			if ( ! is_string( $widget['file'] ) || ! is_string( $widget['class'] ) ) {
				continue;
			}

//			if ( ! preg_match( '/^' . preg_quote( $class_prefix, '/' ) . '[A-Za-z][A-Za-z0-9_]*$/', $widget['class'] ) ) {
//				continue;
//			}

			$file = $this->resolve_widget_file( $demo_dir, $widget['file'] );

			if ( null === $file ) {
				continue;
			}

			$class_key = strtolower( $widget['class'] );

			if ( isset( $seen_classes[ $class_key ] ) || isset( $seen_files[ $file ] ) ) {
				continue;
			}

			$seen_classes[ $class_key ] = true;
			$seen_files[ $file ]        = true;

			$widgets[] = array(
				'file'  => $file,
				'class' => $widget['class'],
			);
		}

		return array(
			'id'       => $manifest['id'],
			'name'     => $manifest['name'],
			'category' => $manifest['category'],
			'dir'      => $demo_dir,
			'widgets'  => $widgets,
		);
	}

	/**
	 * Resolves a manifest widget path and keeps it inside the demo's widgets directory.
	 *
	 * @param string $demo_dir      Absolute path to the demo directory.
	 * @param string $relative_file Manifest file value, e.g. widgets/class-hero.php.
	 * @return string|null Absolute path or null when invalid.
	 */
	private function resolve_widget_file( $demo_dir, $relative_file ) {
		if ( '' === $relative_file || false !== strpos( $relative_file, "\0" ) ) {
			return null;
		}

		$relative_file = str_replace( '\\', '/', $relative_file );

		if ( ! preg_match( '#^widgets/[A-Za-z0-9_-]+\.php$#', $relative_file ) ) {
			return null;
		}

		$widgets_dir = realpath( $demo_dir . '/widgets' );

		if ( false === $widgets_dir || ! is_dir( $widgets_dir ) ) {
			return null;
		}

		$file = realpath( $demo_dir . '/' . $relative_file );

		if (
			false === $file ||
			! is_file( $file ) ||
			! is_readable( $file ) ||
			0 !== strpos( $file, $widgets_dir . DIRECTORY_SEPARATOR )
		) {
			return null;
		}

		return $file;
	}

	/**
	 * Registers one Elementor category per discovered demo.
	 *
	 * @param object $elements_manager Elementor elements manager.
	 * @return void
	 */
	public function register_categories( $elements_manager ) {
		if ( ! is_object( $elements_manager ) || ! method_exists( $elements_manager, 'add_category' ) ) {
			return;
		}

		foreach ( $this->demos as $demo ) {
			$elements_manager->add_category(
				$demo['category'],
				array(
					'title' => $demo['name'],
					'icon'  => 'eicon-nerd',
				)
			);
		}
	}

	/**
	 * Loads and registers every widget declared in the manifests.
	 *
	 * @param object $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		if (
			! is_object( $widgets_manager ) ||
			! method_exists( $widgets_manager, 'register' ) ||
			! class_exists( '\Elementor\Widget_Base' )
		) {
			return;
		}

		foreach ( $this->demos as $demo ) {
			foreach ( $demo['widgets'] as $widget ) {
				if ( ! is_readable( $widget['file'] ) ) {
					continue;
				}

				require_once $widget['file'];

				$class = $widget['class'];

				if ( ! class_exists( $class, false ) || ! is_subclass_of( $class, '\Elementor\Widget_Base' ) ) {
					continue;
				}

				$widgets_manager->register( new $class() );
			}
		}
	}

	/**
	 * Registers (does not enqueue) each demo's shared CSS and JavaScript handles.
	 *
	 * Widgets enqueue them on demand through get_style_depends()/get_script_depends().
	 *
	 * @return void
	 */
	public function register_assets() {
		foreach ( $this->demos as $demo ) {
			$base_url = trailingslashit( SP_PLUGIN_URL . self::DEMOS_DIR . '/' . $demo['id'] );

			if ( is_readable( $demo['dir'] . '/assets/css/style.css' ) ) {
				wp_register_style(
					'sp-' . $demo['id'] . '-style',
					$base_url . 'assets/css/style.css',
					array(),
					SP_VERSION
				);
			}
            if ( is_readable( $demo['dir'] . '/assets/js/script.js' ) ) {
				wp_register_script(
					'sp-' . $demo['id'] . '-script',
					$base_url . 'assets/js/script.js',
					array( 'elementor-frontend' ),
					SP_VERSION,
					true
				);
			}
        }
    }
}
