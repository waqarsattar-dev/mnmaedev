<?php
/**
 * Main plugin bootstrap (Milestone 1 — shell only).
 *
 * @package custom-site-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Singleton loader for custom-site-core.
 */
final class Custom_Site_Core {

	/**
	 * Instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return self
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load translations when present.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'custom-site-core',
			false,
			dirname( plugin_basename( CUSTOM_SITE_CORE_FILE ) ) . '/languages'
		);
	}
}
