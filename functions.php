<?php
/**
 * ZEJ Base theme functions.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and menus.
 *
 * @return void
 */
function zej_base_setup() {
	load_theme_textdomain( 'zej-base', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'caption',
			'comment-form',
			'comment-list',
			'gallery',
			'navigation-widgets',
			'search-form',
			'script',
			'style',
		)
	);
	add_theme_support( 'custom-logo' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_editor_style( 'assets/css/main.css' );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary menu', 'zej-base' ),
			'footer'  => esc_html__( 'Footer menu', 'zej-base' ),
		)
	);
}
add_action( 'after_setup_theme', 'zej_base_setup' );

/**
 * Enqueue public assets.
 *
 * @return void
 */
function zej_base_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'zej-base',
		get_theme_file_uri( '/assets/css/main.css' ),
		array(),
		$version
	);

	wp_enqueue_script(
		'zej-base-navigation',
		get_theme_file_uri( '/assets/js/navigation.js' ),
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'zej_base_enqueue_assets' );
