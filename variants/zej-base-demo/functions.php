<?php
/**
 * ZEJ Base Demo child-theme functions.
 *
 * @package ZEJ_Base_Demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register demo assets.
 *
 * @return void
 */
function zej_base_demo_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'zej-base-demo',
		get_stylesheet_directory_uri() . '/assets/css/demo.css',
		array( 'zej-base' ),
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'zej_base_demo_enqueue_assets' );

/**
 * Register a separate category so demo patterns are easy to remove or ignore.
 *
 * @return void
 */
function zej_base_demo_register_pattern_category() {
	register_block_pattern_category(
		'zej-base-demo',
		array(
			'label'       => esc_html__( 'ZEJ Base Demo', 'zej-base-demo' ),
			'description' => esc_html__( 'Optional presentation patterns supplied by the demo child theme.', 'zej-base-demo' ),
		)
	);
}
add_action( 'init', 'zej_base_demo_register_pattern_category' );
