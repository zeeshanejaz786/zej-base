<?php
/**
 * ZEJ Base performance and front-end cleanup.
 *
 * Optional head cleanup, query-string stripping, script deferral, asset
 * preloading, lazy image loading, and sitemap toggles, each gated behind a
 * theme setting.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// WordPress frontend cleanup.
add_action(
	'init',
	function () {
		if ( zej_setting( 'disable_emojis' ) ) {
			remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
			remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
			// print_emoji_styles was deprecated in WP 6.4; keep the legacy removals
			// for older cores and add the modern wp_enqueue_emoji_styles removals.
			remove_action( 'wp_print_styles', 'print_emoji_styles' );
			remove_action( 'admin_print_styles', 'print_emoji_styles' );
			remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
			remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
			remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
			remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
			remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		}

		if ( zej_setting( 'hide_wp_version' ) ) {
			remove_action( 'wp_head', 'wp_generator' );
		}

		if ( zej_setting( 'disable_wlw_manifest' ) ) {
			remove_action( 'wp_head', 'wlwmanifest_link' );
		}

		if ( zej_setting( 'disable_rsd_link' ) ) {
			remove_action( 'wp_head', 'rsd_link' );
		}

		if ( zej_setting( 'disable_shortlinks' ) ) {
			remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		}

		if ( zej_setting( 'disable_oembed' ) ) {
			remove_action( 'wp_head', 'rest_output_link_wp_head' );
			remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
			remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( zej_setting( 'disable_block_css' ) ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'global-styles' );
			wp_deregister_style( 'wp-block-library' );
			wp_deregister_style( 'wp-block-library-theme' );
			wp_deregister_style( 'classic-theme-styles' );
			wp_deregister_style( 'global-styles' );
		}

		if ( zej_setting( 'disable_img_auto_sizes' ) ) {
			wp_dequeue_script( 'wp-img-auto-sizes' );
			wp_deregister_script( 'wp-img-auto-sizes' );
		}
	},
	100
);

/**
 * Strip the ver cache-busting query var from an asset URL.
 *
 * @since 1.0.0
 *
 * @param string $src Asset URL from the loader.
 * @return string URL with the ver query var removed when the setting is on.
 */
function zej_remove_query_strings( $src ) {
	// Match the ver query var wherever it appears (?ver=… or &ver=…),
	// not only as the first query parameter.
	if ( zej_setting( 'remove_query_vars' ) && false !== strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'zej_remove_query_strings', 10 );
add_filter( 'script_loader_src', 'zej_remove_query_strings', 10 );

/**
 * Mark theme scripts with the core defer loading strategy.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_defer_scripts() {
	if ( ! zej_setting( 'defer_theme_js' ) ) {
		return;
	}

	// Use the core loading strategy (WP 6.3+) so the original tag keeps its
	// id/type/attributes and any inline-after scripts stay intact, instead of
	// rebuilding the <script> tag by hand.
	$defer = apply_filters( 'zej_deferred_script_handles', array( 'zej-nav' ) );
	foreach ( $defer as $handle ) {
		wp_script_add_data( $handle, 'strategy', 'defer' );
	}
}
add_action( 'wp_enqueue_scripts', 'zej_defer_scripts', 100 );

/**
 * Emit preload link tags for fonts registered via the filter.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_preload_assets() {
	$font_preloads = apply_filters( 'zej_font_preloads', array() );

	foreach ( $font_preloads as $font ) {
		echo '<link rel="preload" href="' . esc_url( $font ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}
add_action( 'wp_head', 'zej_preload_assets', 1 );

/**
 * Add loading="lazy" to attachment image attributes when enabled.
 *
 * @since 1.0.0
 *
 * @param array   $attr       Attributes for the image markup.
 * @param WP_Post $attachment Image attachment post.
 * @param string  $size       Requested image size.
 * @return array Attributes, with a lazy loading hint added when the setting is on.
 */
function zej_lazy_load_images( $attr, $attachment, $size ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- required callback signature.
	if ( zej_setting( 'lazy_images' ) && ! isset( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'zej_lazy_load_images', 10, 3 );

add_filter(
	'wp_sitemaps_enabled',
	function ( $enabled ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- required callback signature.
		return (bool) zej_setting( 'enable_sitemaps' );
	}
);

add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		if ( zej_setting( 'disable_author_sitemap' ) && $name === 'users' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- reads as a natural equality test.
			return false;
		}
		return $provider;
	},
	10,
	2
);
