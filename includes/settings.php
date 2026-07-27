<?php
/**
 * Theme settings model: defaults, storage, sanitizing, and code output.
 *
 * Defines the settings schema, reads and writes the stored option blob with
 * per-key sanitizing, and prints any enabled custom head, body, and footer code.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the full set of default settings, filterable by third parties.
 *
 * @since 1.0.0
 *
 * @return array Map of setting key to default value.
 */
function zej_settings_defaults() {
	return apply_filters(
		'zej_settings_defaults',
		array(
			'business_name'          => get_bloginfo( 'name' ),
			'contact_email'          => get_bloginfo( 'admin_email' ),
			'phone'                  => '',
			'address'                => '',
			'social_links'           => '',
			'default_og_image'       => '',
			'footer_text'            => '',
			'asset_builder'          => 1,
			'minify_css'             => 1,
			'minify_js'              => 1,
			'disable_emojis'         => 1,
			'disable_block_css'      => 1,
			'disable_oembed'         => 1,
			'disable_wlw_manifest'   => 1,
			'disable_rsd_link'       => 1,
			'disable_shortlinks'     => 1,
			'disable_img_auto_sizes' => 1,
			'enable_sitemaps'        => 1,
			'disable_author_sitemap' => 1,
			'remove_query_vars'      => 0,
			'lazy_images'            => 1,
			'defer_theme_js'         => 1,
			'security_headers'       => 1,
			'csp_mode'               => 'basic',
			'disable_xmlrpc'         => 1,
			'disable_file_edit'      => 1,
			'hide_wp_version'        => 1,
			'remove_x_powered_by'    => 1,
			'restrict_rest'          => 0,
			'limit_login'            => 1,
			'disable_author_enum'    => 1,
			'enable_seo'             => 1,
			'enable_open_graph'      => 1,
			'enable_twitter'         => 1,
			'default_meta_desc'      => get_bloginfo( 'description' ),
			'enable_schema'          => 1,
			'schema_type'            => 'Person',
			'schema_name'            => get_bloginfo( 'name' ),
			'schema_job_title'       => '',
			'schema_description'     => get_bloginfo( 'description' ),
			'schema_area_served'     => 'Worldwide',
			'schema_price_range'     => '$$',
			'schema_same_as'         => '',
			'enable_smtp'            => 0,
			'smtp_host'              => '',
			'smtp_port'              => '465',
			'smtp_user'              => '',
			'smtp_pass'              => '',
			'smtp_from'              => '',
			'smtp_name'              => get_bloginfo( 'name' ),
			'smtp_encryption'        => 'ssl',
			'enable_code_inject'     => 0,
			'head_code'              => '',
			'body_open_code'         => '',
			'footer_code'            => '',
			'custom_css'             => '',
		)
	);
}

/**
 * Return the stored settings merged over the defaults.
 *
 * @since 1.0.0
 *
 * @return array The effective settings, with every default key present.
 */
function zej_get_settings() {
	$saved = get_option( 'zej_base_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), zej_settings_defaults() );
}

/**
 * Return a single setting value by key.
 *
 * @since 1.0.0
 *
 * @param string $key     Setting key to look up.
 * @param mixed  $default Value returned when the key is absent. Default null.
 * @return mixed The stored setting value, or the fallback when not set.
 */
function zej_setting( $key, $default = null ) {
	$settings = zej_get_settings();
	return array_key_exists( $key, $settings ) ? $settings[ $key ] : $default;
}

/**
 * Return the keys treated as booleans by the sanitizer.
 *
 * Uses an explicit map rather than inferring a field's type from its default
 * value: '465' is a string default but a numeric port, and inferring "numeric"
 * would coerce it to a 1/0 checkbox on every save and break outgoing mail.
 *
 * @since 1.0.0
 *
 * @return string[] Setting keys stored as 0/1 booleans.
 */
function zej_settings_boolean_keys() {
	return array(
		'asset_builder',
		'minify_css',
		'minify_js',
		'disable_emojis',
		'disable_block_css',
		'disable_oembed',
		'disable_wlw_manifest',
		'disable_rsd_link',
		'disable_shortlinks',
		'disable_img_auto_sizes',
		'enable_sitemaps',
		'disable_author_sitemap',
		'remove_query_vars',
		'lazy_images',
		'defer_theme_js',
		'security_headers',
		'disable_xmlrpc',
		'disable_file_edit',
		'hide_wp_version',
		'remove_x_powered_by',
		'restrict_rest',
		'limit_login',
		'disable_author_enum',
		'enable_seo',
		'enable_open_graph',
		'enable_twitter',
		'enable_schema',
		'enable_smtp',
		'enable_code_inject',
	);
}

/**
 * Return the keys that hold raw code-injection snippets.
 *
 * @since 1.0.0
 *
 * @return string[] Setting keys whose values are stored as raw code.
 */
function zej_settings_code_keys() {
	return array( 'head_code', 'body_open_code', 'footer_code', 'custom_css' );
}

/**
 * Sanitize and persist the settings blob.
 *
 * Expects $input already unslashed by the caller (see admin-menu.php). Returns
 * an array describing the write so the caller can render an accurate notice.
 *
 * @param array $input Unslashed, POSTed settings.
 * @return array { clean: array, updated: bool, code_blocked: bool }
 */
function zej_update_settings( $input ) {
	if ( ! is_array( $input ) ) {
		$input = array();
	}

	$defaults = zej_settings_defaults();
	$current  = zej_get_settings();
	// Start from stored values so any key missing from this POST is preserved.
	$clean = $current;

	$boolean_keys  = zej_settings_boolean_keys();
	$code_keys     = zej_settings_code_keys();
	$absint_keys   = array( 'smtp_port' );
	$email_keys    = array( 'contact_email', 'smtp_user', 'smtp_from' );
	$url_keys      = array( 'default_og_image' );
	$textarea_keys = array( 'address', 'social_links', 'default_meta_desc', 'schema_description', 'schema_same_as' );

	$code_blocked = false;

	foreach ( $defaults as $key => $default ) {
		$present = array_key_exists( $key, $input );
		$value   = $present ? $input[ $key ] : ( isset( $current[ $key ] ) ? $current[ $key ] : $default );

		// Code-injection fields: only touch a key that was actually submitted,
		// and never blank a stored value when the user lacks unfiltered_html.
		if ( in_array( $key, $code_keys, true ) ) {
			if ( ! $present ) {
				$clean[ $key ] = isset( $current[ $key ] ) ? $current[ $key ] : $default;
				continue;
			}
			if ( current_user_can( 'unfiltered_html' ) ) {
				// Already unslashed at the entry point; do not unslash again here.
				$clean[ $key ] = (string) $value;
			} else {
				$clean[ $key ] = isset( $current[ $key ] ) ? $current[ $key ] : $default;
				$code_blocked  = true;
			}
			continue;
		}

		// SMTP password: an empty submit means "keep the saved secret". The
		// secret is never rendered back into the form, so a blank field is the
		// normal unchanged state, not a request to clear it.
		// Preferred home for this secret is a wp-config.php constant
		// (define('ZEJ_SMTP_PASS', '...')), which keeps it out of the database
		// entirely; see smtp.php.
		if ( 'smtp_pass' === $key ) {
			$submitted     = sanitize_text_field( $value );
			$clean[ $key ] = ( '' === $submitted )
				? ( isset( $current[ $key ] ) ? (string) $current[ $key ] : '' )
				: $submitted;
			continue;
		}

		if ( in_array( $key, $boolean_keys, true ) ) {
			$clean[ $key ] = empty( $value ) ? 0 : 1;
			continue;
		}

		if ( in_array( $key, $absint_keys, true ) ) {
			$clean[ $key ] = absint( $value );
			continue;
		}

		if ( in_array( $key, $email_keys, true ) ) {
			$clean[ $key ] = sanitize_email( $value );
			continue;
		}

		if ( in_array( $key, $url_keys, true ) ) {
			$clean[ $key ] = esc_url_raw( $value );
			continue;
		}

		if ( in_array( $key, $textarea_keys, true ) ) {
			$clean[ $key ] = sanitize_textarea_field( $value );
			continue;
		}

		$clean[ $key ] = sanitize_text_field( $value );
	}

	// Store with autoload disabled: the blob carries the SMTP secret and does
	// not need to load on every front-end request.
	$updated = update_option( 'zej_base_settings', $clean, false );

	return array(
		'clean'        => $clean,
		'updated'      => (bool) $updated,
		'code_blocked' => $code_blocked,
	);
}

/**
 * Delete every generated file in the theme asset cache directory.
 *
 * Leaves the .gitkeep placeholder in place and is a no-op when the directory
 * does not exist.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_clear_asset_cache() {
	$cache_dir = get_template_directory() . '/assets/cache';
	if ( ! is_dir( $cache_dir ) ) {
		return;
	}

	$files = glob( $cache_dir . '/*' );
	if ( false === $files ) {
		return;
	}

	foreach ( $files as $file ) {
		if ( is_file( $file ) && '.gitkeep' !== basename( $file ) ) {
			wp_delete_file( $file );
		}
	}
}

/**
 * Print the configured custom CSS and head code in wp_head.
 *
 * Emits nothing when code injection is disabled by setting or by the
 * ZEJ_DISABLE_CODE_INJECTION constant. Head code is stored only by users with
 * the unfiltered_html capability, so it is printed verbatim by design.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_output_head_code() {
	if ( defined( 'ZEJ_DISABLE_CODE_INJECTION' ) && ZEJ_DISABLE_CODE_INJECTION ) {
		return;
	}
	if ( ! zej_setting( 'enable_code_inject' ) ) {
		return;
	}

	$css  = zej_setting( 'custom_css' );
	$code = zej_setting( 'head_code' );

	if ( $css ) {
		// Strip any tags so a stray </style> cannot break out of the element.
		echo "<style id=\"zej-custom-css\">\n" . wp_strip_all_tags( $css ) . "\n</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS is tag-stripped and wrapped in a style element by design.
	}

	if ( $code ) {
		echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- raw head code, saved only by an unfiltered_html user.
	}
}
add_action( 'wp_head', 'zej_output_head_code', 99 );

/**
 * Print the configured body-open code in wp_body_open.
 *
 * Emits nothing when code injection is disabled by setting or by the
 * ZEJ_DISABLE_CODE_INJECTION constant. The snippet is saved only by users with
 * the unfiltered_html capability, so it is printed verbatim by design.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_output_body_open_code() {
	if ( defined( 'ZEJ_DISABLE_CODE_INJECTION' ) && ZEJ_DISABLE_CODE_INJECTION ) {
		return;
	}
	if ( zej_setting( 'enable_code_inject' ) && zej_setting( 'body_open_code' ) ) {
		echo zej_setting( 'body_open_code' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- raw body-open code, saved only by an unfiltered_html user.
	}
}
add_action( 'wp_body_open', 'zej_output_body_open_code', 1 );

/**
 * Print the configured footer code in wp_footer.
 *
 * Emits nothing when code injection is disabled by setting or by the
 * ZEJ_DISABLE_CODE_INJECTION constant. The snippet is saved only by users with
 * the unfiltered_html capability, so it is printed verbatim by design.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_output_footer_code() {
	if ( defined( 'ZEJ_DISABLE_CODE_INJECTION' ) && ZEJ_DISABLE_CODE_INJECTION ) {
		return;
	}
	if ( zej_setting( 'enable_code_inject' ) && zej_setting( 'footer_code' ) ) {
		echo zej_setting( 'footer_code' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- raw footer code, saved only by an unfiltered_html user.
	}
}
add_action( 'wp_footer', 'zej_output_footer_code', 99 );
