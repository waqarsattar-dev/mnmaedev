<?php
/**
 * Plugin Name:       Custom Site Core
 * Plugin URI:        https://example.com
 * Description:       Custom functionality for the event management site: CPTs, taxonomies, blocks, bilingual helpers, schema, and forms. No presentation logic.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            Event Management Project
 * License:           GPL-2.0-or-later
 * Text Domain:       custom-site-core
 *
 * @package custom-site-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CUSTOM_SITE_CORE_VERSION', '0.1.0' );
define( 'CUSTOM_SITE_CORE_FILE', __FILE__ );
define( 'CUSTOM_SITE_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'CUSTOM_SITE_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load plugin modules (CPTs, blocks, i18n routing) as they are added in later milestones.
 */
require_once CUSTOM_SITE_CORE_PATH . 'includes/class-custom-site-core.php';

Custom_Site_Core::instance();
