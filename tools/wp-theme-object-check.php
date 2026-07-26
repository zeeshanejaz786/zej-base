<?php
/**
 * Verify packaged parent and child theme metadata inside a WordPress runtime.
 *
 * Set ZEJ_THEME_QA_ROOT to a directory containing both extracted theme
 * folders, then run this file through `wp eval-file`.
 *
 * @package ZEJ_Base
 */

$root = getenv( 'ZEJ_THEME_QA_ROOT' );

if ( ! $root || ! is_dir( $root ) ) {
	WP_CLI::error( 'ZEJ_THEME_QA_ROOT must point to the extracted package directory.' );
}

$parent = new WP_Theme( 'zej-base', $root );
$child  = new WP_Theme( 'zej-base-demo', $root );

if ( $parent->errors() ) {
	WP_CLI::error( 'Parent theme: ' . $parent->errors()->get_error_message() );
}

if ( $child->errors() ) {
	WP_CLI::error( 'Child theme: ' . $child->errors()->get_error_message() );
}

if ( 'zej-base' !== $child->get( 'Template' ) ) {
	WP_CLI::error( 'The demo package does not reference the ZEJ Base parent.' );
}

WP_CLI::success(
	sprintf(
		'Recognized %1$s %2$s and %3$s %4$s with a valid parent link.',
		$parent->get( 'Name' ),
		$parent->get( 'Version' ),
		$child->get( 'Name' ),
		$child->get( 'Version' )
	)
);
