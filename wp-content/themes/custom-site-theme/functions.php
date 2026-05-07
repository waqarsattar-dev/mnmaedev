<?php
/**
 * Custom Site Theme — presentation layer only.
 *
 * @package custom-site-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CUSTOM_SITE_THEME_VERSION', '0.1.0' );

/**
 * Sets up theme defaults and registers support.
 */
function custom_site_theme_setup() {
	add_theme_support( 'block-templates' );
	add_theme_support( 'block-template-parts' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
}
add_action( 'after_setup_theme', 'custom_site_theme_setup' );

/**
 * Enqueue front-end assets (lean; theme.json supplies global styles).
 */
function custom_site_theme_enqueue_assets() {
	wp_enqueue_style(
		'custom-site-theme-global',
		get_template_directory_uri() . '/assets/css/global.css',
		array(),
		CUSTOM_SITE_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'custom_site_theme_enqueue_assets' );
