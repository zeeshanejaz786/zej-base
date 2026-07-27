<?php
/**
 * ZEJ Base asset builder.
 *
 * Concatenates CSS into assets/cache and versions JS files. Full-page caching
 * is intentionally left to hosting, CDN, or cache plugins.
 *
 * Single source of truth: assets/css/main.css. Its @import list defines
 * exactly which stylesheets ship, in what order. When the asset builder is
 * off, the browser loads main.css and resolves those same @imports; when on,
 * the builder concatenates the same list into a fingerprinted bundle. The two
 * code paths can no longer drift, so toggling the builder never changes the
 * rendered appearance.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return glob() matches as an array, never the false it emits on error.
 *
 * A false result is not safely iterable, so always hand callers a real array.
 *
 * @since 1.0.0
 *
 * @param string $pattern Glob pattern.
 * @return array Matching paths, or an empty array when glob() fails.
 */
function zej_glob( $pattern ) {
	$matches = glob( $pattern );
	return is_array( $matches ) ? $matches : array();
}

/**
 * Resolve the ordered list of CSS source files from main.css's @import list.
 * Commented-out @import lines (inside block comments) are ignored, so main.css
 * is the one place that decides what ships.
 *
 * @since 1.0.0
 *
 * @return array Absolute paths, in import order, de-duplicated.
 */
function zej_css_source_files() {
	$theme_dir = get_template_directory();
	$entry     = $theme_dir . '/assets/css/main.css';
	$files     = array();

	if ( ! file_exists( $entry ) ) {
		return $files;
	}

	$contents = file_get_contents( $entry );
	if ( false === $contents ) {
		return $files;
	}

	// Strip block comments first so commented-out @import lines never count.
	$contents = preg_replace( '/\/\*.*?\*\//s', '', $contents );

	if ( preg_match_all( '/@import\s+(?:url\(\s*)?[\'"]([^\'"]+)[\'"]/', $contents, $imports ) ) {
		foreach ( $imports[1] as $relative ) {
			$path = $theme_dir . '/assets/css/' . ltrim( $relative, '/' );
			if ( file_exists( $path ) && ! in_array( $path, $files, true ) ) {
				$files[] = $path;
			}
		}
	}

	return $files;
}

/**
 * Record a build failure so an admin notice can surface it. The build runs on
 * front-end requests, so persist through a transient the admin screen reads.
 *
 * @since 1.0.0
 *
 * @param string $cache_dir Directory that could not be written.
 * @return void
 */
function zej_asset_builder_report_failure( $cache_dir ) {
	set_transient( 'zej_asset_builder_error', $cache_dir, HOUR_IN_SECONDS );
}

add_action( 'admin_notices', 'zej_asset_builder_admin_notice' );
/**
 * Warn in wp-admin when the CSS cache directory is not writable.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_asset_builder_admin_notice() {
	$cache_dir = get_transient( 'zej_asset_builder_error' );
	if ( ! $cache_dir ) {
		return;
	}

	echo '<div class="notice notice-warning is-dismissible"><p>';
	echo esc_html(
		sprintf(
			/* translators: %s: cache directory path. */
			__( 'ZEJ asset builder could not write to %s. Serving the unbundled stylesheet instead. Check directory permissions or disable the asset builder.', 'zej-base' ),
			$cache_dir
		)
	);
	echo '</p></div>';
}

/**
 * Build (or reuse) the concatenated CSS bundle and return its URL.
 * Falls back to main.css whenever the cache cannot be written, so a read-only
 * host degrades to a working stylesheet instead of a 404.
 *
 * @since 1.0.0
 *
 * @return string Stylesheet URL to enqueue.
 */
function zej_build_css() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();
	$cache_dir = $theme_dir . '/assets/cache';
	$main_url  = $theme_uri . '/assets/css/main.css';

	if ( ! zej_setting( 'asset_builder' ) ) {
		return $main_url;
	}

	$files = zej_css_source_files();
	$files = apply_filters( 'zej_css_build_files', $files );

	if ( empty( $files ) ) {
		return $main_url;
	}

	// Freshness key covers file identity/mtime/size AND the minify toggle, so
	// flipping Minify produces a new fingerprint and forces a rebuild.
	$latest_mtime    = 0;
	$signature_parts = array( 'minify_css:' . ( zej_setting( 'minify_css' ) ? '1' : '0' ) );

	foreach ( $files as $file ) {
		if ( file_exists( $file ) ) {
			$mtime             = filemtime( $file );
			$latest_mtime      = max( $latest_mtime, $mtime );
			$signature_parts[] = $file . ':' . $mtime . ':' . filesize( $file );
		}
	}

	$fingerprint = substr( md5( implode( '|', $signature_parts ) ), 0, 12 );
	$cache_file  = $cache_dir . '/bundle-' . $fingerprint . '.css';
	$cache_url   = $theme_uri . '/assets/cache/bundle-' . $fingerprint . '.css?' . $latest_mtime;

	if ( file_exists( $cache_file ) ) {
		return $cache_url;
	}

	if ( ! is_dir( $cache_dir ) ) {
		if ( ! wp_mkdir_p( $cache_dir ) ) {
			zej_asset_builder_report_failure( $cache_dir );
			return $main_url . '?' . $latest_mtime;
		}
	}

	$combined = '';
	foreach ( $files as $file ) {
		if ( ! file_exists( $file ) ) {
			continue;
		}

		$css = file_get_contents( $file );
		if ( false === $css ) {
			continue;
		}

		$css = str_replace( "url('../../fonts/", "url('../fonts/", $css );
		$css = str_replace( "url('../../images/", "url('../images/", $css );

		if ( zej_setting( 'minify_css' ) ) {
			$css = preg_replace( '/\/\*.*?\*\//s', '', $css );
			$css = preg_replace( '/\s+/', ' ', $css );
			// Exclude + and ~ from the collapse class so calc() operators and
			// nth-child(2n + 1) / sibling combinators survive minification.
			$css = preg_replace( '/\s*([{}:;,>])\s*/', '$1', $css );
			$css = preg_replace( '/;(?=\s*})/', '', $css );
		}

		$combined .= trim( $css ) . "\n";
	}

	// Write to a unique temp file then rename() so a reader never sees a
	// half-written bundle, and a failed write cannot leave a truncated file.
	$tmp_file = $cache_file . '.' . uniqid( '', true ) . '.tmp';

	if ( false === file_put_contents( $tmp_file, $combined ) ) {
		zej_asset_builder_report_failure( $cache_dir );
		return $main_url . '?' . $latest_mtime;
	}

	if ( ! @rename( $tmp_file, $cache_file ) ) {
		@unlink( $tmp_file );
		zej_asset_builder_report_failure( $cache_dir );
		return $main_url . '?' . $latest_mtime;
	}

	// Write succeeded: clear any stale failure notice and prune old bundles.
	delete_transient( 'zej_asset_builder_error' );

	foreach ( zej_glob( $cache_dir . '/bundle-*.css' ) as $old_bundle ) {
		if ( $old_bundle !== $cache_file ) {
			wp_delete_file( $old_bundle );
		}
	}

	return $cache_url;
}

/**
 * Enumerate front-end JS files and return them with cache-busting mtimes.
 *
 * JS minification is intentionally NOT done here. A regex "minifier" that
 * strips // lines and collapses whitespace corrupts any script with a trailing
 * // comment or significant whitespace (template literals, regexes). Real JS
 * minification belongs in a proper build step (esbuild/terser), not a runtime
 * regex, so files are served as-authored with an mtime query for cache busting.
 *
 * @since 1.0.0
 *
 * @return array Handle => [ 'url' => string, 'mtime' => int ].
 */
function zej_build_js() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();
	$bundles   = array();

	foreach ( zej_glob( $theme_dir . '/assets/js/*.js' ) as $file ) {
		$handle = basename( $file, '.js' );
		$mtime  = filemtime( $file );

		$bundles[ $handle ] = array(
			'url'   => $theme_uri . '/assets/js/' . basename( $file ) . '?' . $mtime,
			'mtime' => $mtime,
		);
	}

	return apply_filters( 'zej_js_build_files', $bundles );
}
