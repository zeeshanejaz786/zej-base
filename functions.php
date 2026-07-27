<?php
/**
 * ZEJ Base theme functions and bootstrap.
 *
 * Loads theme includes and registers core setup and asset hooks.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load theme includes.
require_once get_template_directory() . '/includes/settings.php';
require_once get_template_directory() . '/includes/asset-builder.php';
require_once get_template_directory() . '/includes/performance.php';
require_once get_template_directory() . '/includes/security.php';
require_once get_template_directory() . '/includes/seo.php';
require_once get_template_directory() . '/includes/schema.php';
require_once get_template_directory() . '/includes/admin-menu.php';
require_once get_template_directory() . '/includes/smtp.php';
require_once get_template_directory() . '/includes/image-helpers.php';

/**
 * Register core theme supports and navigation menus.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'gallery',
			'caption',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'zej-base' ),
			'mobile'  => __( 'Mobile Menu', 'zej-base' ),
			'footer'  => __( 'Footer Menu', 'zej-base' ),
		)
	);
}
add_action( 'after_setup_theme', 'zej_theme_setup' );

/**
 * Enqueue the compiled theme styles and scripts.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_enqueue_assets() {
	$css_url = zej_build_css();
	$js      = zej_build_js();

	wp_enqueue_style( 'zej-styles', $css_url, array(), null );

	if ( isset( $js['nav'] ) ) {
		wp_enqueue_script( 'zej-nav', $js['nav']['url'], array(), null, true );
	}

	// Per-template stylesheets can be enqueued conditionally here, for example a page-specific stylesheet gated on a template check.
}
add_action( 'wp_enqueue_scripts', 'zej_enqueue_assets' );
