<?php
/**
 * Admin settings screen: menu, tabs, form handling, and field renderers.
 *
 * Registers the ZEJ Base admin page, processes its save, cache-clear, and SMTP
 * test submissions, and renders the tabbed settings form.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the ZEJ Base top-level admin menu page.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_admin_menu() {
	add_menu_page(
		'ZEJ Base',
		'ZEJ Base',
		'manage_options',
		'zej-base',
		'zej_settings_page',
		'dashicons-admin-generic',
		60
	);
}
add_action( 'admin_menu', 'zej_admin_menu' );

/**
 * Return the settings screen tab slugs mapped to their labels.
 *
 * @since 1.0.0
 *
 * @return string[] Map of tab slug to display label.
 */
function zej_settings_tabs() {
	return array(
		'general'     => 'General',
		'performance' => 'Performance',
		'security'    => 'Security',
		'seo'         => 'SEO',
		'schema'      => 'Schema',
		'smtp'        => 'SMTP',
		'advanced'    => 'Advanced',
	);
}

/**
 * Render the settings page and handle its form submissions.
 *
 * Processes the save, clear-cache, and SMTP-test posts (each nonce-checked),
 * then outputs the tabbed settings form for the current tab.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notices = array();

	if ( isset( $_POST['zej_base_save'] ) ) {
		check_admin_referer( 'zej_base_save' );
		// Unslash once here at the entry point (WordPress adds slashes to
		// $_POST) with an is_array() guard, then hand clean input downstream.
		$raw    = isset( $_POST['zej_base_settings'] ) ? wp_unslash( $_POST['zej_base_settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each key is sanitized per-type in zej_update_settings().
		$input  = is_array( $raw ) ? $raw : array();
		$result = zej_update_settings( $input );

		if ( ! empty( $result['updated'] ) ) {
			$notices[] = array( 'success', 'ZEJ Base settings saved.' );
		} else {
			$notices[] = array( 'info', 'No changes to save.' );
		}
		if ( ! empty( $result['code_blocked'] ) ) {
			$notices[] = array( 'warning', 'Your account cannot save custom code (missing the unfiltered_html capability). Existing code-injection snippets were left unchanged.' );
		}
	}

	if ( isset( $_POST['zej_clear_cache'] ) ) {
		check_admin_referer( 'zej_base_save' );
		zej_clear_asset_cache();
		$notices[] = array( 'success', 'Asset cache cleared.' );
	}

	if ( isset( $_POST['zej_smtp_test'] ) ) {
		check_admin_referer( 'zej_base_save' );
		$to        = sanitize_email( wp_unslash( $_POST['zej_smtp_test_to'] ?? get_bloginfo( 'admin_email' ) ) );
		$sent      = wp_mail( $to, 'SMTP Test', 'This is a test email from ZEJ Base.' );
		$notices[] = $sent
			? array( 'success', 'Test email sent.' )
			: array( 'error', 'Test email failed. Check your SMTP settings.' );
	}

	$tab      = sanitize_key( $_GET['tab'] ?? 'general' );
	$tabs     = zej_settings_tabs();
	$settings = zej_get_settings();

	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = 'general';
	}
	?>
	<div class="wrap">
		<h1>ZEJ Base</h1>

		<?php foreach ( $notices as $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice[0] ); ?> is-dismissible"><p><?php echo esc_html( $notice[1] ); ?></p></div>
		<?php endforeach; ?>

		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a class="nav-tab <?php echo $tab === $slug ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=zej-base&tab=' . $slug ) ); ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post">
			<?php wp_nonce_field( 'zej_base_save' ); ?>
			<?php zej_settings_tab_fields( $tab, $settings ); ?>
			<p class="submit">
				<input type="submit" name="zej_base_save" class="button button-primary" value="Save Settings">
				<?php if ( $tab === 'performance' ) : // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved. ?>
					<input type="submit" name="zej_clear_cache" class="button" value="Clear Asset Cache">
				<?php endif; ?>
				<?php if ( $tab === 'smtp' ) : // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved. ?>
					<input type="email" name="zej_smtp_test_to" value="<?php echo esc_attr( get_bloginfo( 'admin_email' ) ); ?>" class="regular-text" style="margin-left:12px;">
					<input type="submit" name="zej_smtp_test" class="button" value="Send Test Email">
				<?php endif; ?>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Render the field rows for a single settings tab.
 *
 * @since 1.0.0
 *
 * @param string $tab      Slug of the tab being rendered.
 * @param array  $settings Current settings values used to populate fields.
 * @return void
 */
function zej_settings_tab_fields( $tab, $settings ) {
	echo '<table class="form-table" role="presentation"><tbody>';

	if ( $tab === 'general' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		zej_text_field( 'business_name', 'Business/Site Name', $settings );
		zej_email_field( 'contact_email', 'Contact Email', $settings );
		zej_text_field( 'phone', 'Phone', $settings );
		zej_textarea_field( 'address', 'Address', $settings );
		zej_textarea_field( 'social_links', 'Social Links', $settings, 'One URL per line.' );
		zej_url_field( 'default_og_image', 'Default OG Image', $settings );
		zej_text_field( 'footer_text', 'Footer Text', $settings );
	}

	if ( $tab === 'performance' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		zej_checkbox_field( 'asset_builder', 'Enable asset builder', $settings );
		zej_checkbox_field( 'minify_css', 'Minify CSS bundle', $settings );
		zej_checkbox_field( 'minify_js', 'Minify JS files', $settings );
		zej_checkbox_field( 'disable_emojis', 'Disable emoji assets', $settings );
		zej_checkbox_field( 'disable_block_css', 'Disable block/global styles on frontend', $settings );
		zej_checkbox_field( 'disable_oembed', 'Disable oEmbed discovery links', $settings );
		zej_checkbox_field( 'disable_wlw_manifest', 'Disable WLW manifest link', $settings );
		zej_checkbox_field( 'disable_rsd_link', 'Disable RSD link', $settings );
		zej_checkbox_field( 'disable_shortlinks', 'Disable shortlink output', $settings );
		zej_checkbox_field( 'disable_img_auto_sizes', 'Disable WordPress image auto-sizes script', $settings );
		zej_checkbox_field( 'enable_sitemaps', 'Enable WordPress sitemaps', $settings );
		zej_checkbox_field( 'disable_author_sitemap', 'Remove author sitemap', $settings );
		zej_checkbox_field( 'remove_query_vars', 'Remove version query strings from assets', $settings );
		zej_checkbox_field( 'lazy_images', 'Lazy load attachment images', $settings );
		zej_checkbox_field( 'defer_theme_js', 'Defer theme JavaScript', $settings );
	}

	if ( $tab === 'security' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		zej_checkbox_field( 'security_headers', 'Enable security headers', $settings );
		zej_select_field(
			'csp_mode',
			'Content Security Policy',
			$settings,
			array(
				'off'    => 'Off',
				'basic'  => 'Basic',
				'strict' => 'Strict',
			)
		);
		zej_checkbox_field( 'disable_xmlrpc', 'Disable XML-RPC', $settings );
		zej_checkbox_field( 'disable_file_edit', 'Disable theme/plugin file editor', $settings );
		zej_checkbox_field( 'hide_wp_version', 'Hide WordPress version', $settings );
		zej_checkbox_field( 'remove_x_powered_by', 'Remove X-Powered-By header', $settings );
		zej_checkbox_field( 'restrict_rest', 'Restrict REST API for logged-out users', $settings );
		zej_checkbox_field( 'limit_login', 'Limit login attempts', $settings );
		zej_checkbox_field( 'disable_author_enum', 'Disable author enumeration', $settings );
	}

	if ( $tab === 'seo' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		zej_checkbox_field( 'enable_seo', 'Enable ZEJ SEO output', $settings );
		zej_checkbox_field( 'enable_open_graph', 'Enable Open Graph tags', $settings );
		zej_checkbox_field( 'enable_twitter', 'Enable Twitter card tags', $settings );
		zej_textarea_field( 'default_meta_desc', 'Default Meta Description', $settings );
		zej_url_field( 'default_og_image', 'Default OG Image', $settings );
	}

	if ( $tab === 'schema' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		zej_checkbox_field( 'enable_schema', 'Enable schema output', $settings );
		zej_select_field(
			'schema_type',
			'Primary Schema Type',
			$settings,
			array(
				'Person'              => 'Person',
				'Organization'        => 'Organization',
				'ProfessionalService' => 'ProfessionalService',
				'LocalBusiness'       => 'LocalBusiness',
			)
		);
		zej_text_field( 'schema_name', 'Name', $settings );
		zej_text_field( 'schema_job_title', 'Job Title', $settings );
		zej_textarea_field( 'schema_description', 'Description', $settings );
		zej_text_field( 'schema_area_served', 'Area Served', $settings );
		zej_text_field( 'schema_price_range', 'Price Range', $settings );
		zej_textarea_field( 'schema_same_as', 'SameAs Links', $settings, 'One URL per line.' );
	}

	if ( $tab === 'smtp' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		zej_checkbox_field( 'enable_smtp', 'Enable SMTP', $settings );
		zej_text_field( 'smtp_host', 'SMTP Host', $settings );
		zej_text_field( 'smtp_port', 'SMTP Port', $settings );
		zej_email_field( 'smtp_user', 'SMTP Username/Email', $settings );
		zej_password_field( 'smtp_pass', 'SMTP Password', $settings );
		zej_email_field( 'smtp_from', 'From Email', $settings );
		zej_text_field( 'smtp_name', 'From Name', $settings );
		zej_select_field(
			'smtp_encryption',
			'Encryption',
			$settings,
			array(
				'ssl' => 'SSL',
				'tls' => 'TLS',
				''    => 'None',
			)
		);
	}

	if ( $tab === 'advanced' ) { // phpcs:ignore WordPress.PHP.YodaConditions.NotYoda -- existing comparison order preserved.
		echo '<tr><th scope="row">Code Injection</th><td><p class="description">Use for analytics, pixels, verification tags, chat widgets, and small CSS fixes. PHP snippets are intentionally not supported.</p></td></tr>';
		if ( defined( 'ZEJ_DISABLE_CODE_INJECTION' ) && ZEJ_DISABLE_CODE_INJECTION ) {
			echo '<tr><td colspan="2"><div class="notice notice-warning inline"><p>Code injection output is currently suppressed by the <code>ZEJ_DISABLE_CODE_INJECTION</code> constant. Saved snippets are stored but will not be printed on the site until the constant is removed.</p></div></td></tr>';
		}
		zej_checkbox_field( 'enable_code_inject', 'Enable code injection', $settings );
		zej_code_field( 'head_code', 'Header Scripts / Head Code', $settings );
		zej_code_field( 'body_open_code', 'Body Open Code', $settings );
		zej_code_field( 'footer_code', 'Footer Scripts', $settings );
		zej_code_field( 'custom_css', 'Custom CSS', $settings );
	}

	echo '</tbody></table>';
}

/**
 * Return a settings value for a field, or an empty string when absent.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key to read.
 * @param array  $settings Current settings values.
 * @return mixed The stored value, or an empty string when not set.
 */
function zej_field_value( $key, $settings ) {
	return $settings[ $key ] ?? '';
}

/**
 * Render a single-line text input row.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key, used for the field name and id.
 * @param string $label    Field label text.
 * @param array  $settings Current settings values.
 * @return void
 */
function zej_text_field( $key, $label, $settings ) {
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="zej_base_settings[%1$s]" value="%3$s" class="regular-text"></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( zej_field_value( $key, $settings ) )
	);
}

/**
 * Render an email input row.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key, used for the field name and id.
 * @param string $label    Field label text.
 * @param array  $settings Current settings values.
 * @return void
 */
function zej_email_field( $key, $label, $settings ) {
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="email" id="%1$s" name="zej_base_settings[%1$s]" value="%3$s" class="regular-text"></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( zej_field_value( $key, $settings ) )
	);
}

/**
 * Render a URL input row.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key, used for the field name and id.
 * @param string $label    Field label text.
 * @param array  $settings Current settings values.
 * @return void
 */
function zej_url_field( $key, $label, $settings ) {
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="url" id="%1$s" name="zej_base_settings[%1$s]" value="%3$s" class="regular-text"></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( zej_field_value( $key, $settings ) )
	);
}

/**
 * Render a password input row that never echoes the stored secret.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key, used for the field name and id.
 * @param string $label    Field label text.
 * @param array  $settings Current settings values.
 * @return void
 */
function zej_password_field( $key, $label, $settings ) {
	// Never render the stored secret back into page source; a blank submit
	// keeps the saved value (see zej_update_settings).
	$has_value = zej_field_value( $key, $settings ) !== '';
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="password" id="%1$s" name="zej_base_settings[%1$s]" value="" placeholder="%3$s" class="regular-text" autocomplete="new-password"></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $has_value ? 'leave blank to keep the saved password' : '' )
	);
}

/**
 * Render a multi-line textarea row with an optional description.
 *
 * @since 1.0.0
 *
 * @param string $key         Setting key, used for the field name and id.
 * @param string $label       Field label text.
 * @param array  $settings    Current settings values.
 * @param string $description Optional description shown below the field. Default ''.
 * @return void
 */
function zej_textarea_field( $key, $label, $settings, $description = '' ) {
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><textarea id="%1$s" name="zej_base_settings[%1$s]" rows="4" class="large-text">%3$s</textarea>%4$s</td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_textarea( zej_field_value( $key, $settings ) ),
		$description ? '<p class="description">' . esc_html( $description ) . '</p>' : ''
	);
}

/**
 * Render a monospace code textarea row.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key, used for the field name and id.
 * @param string $label    Field label text.
 * @param array  $settings Current settings values.
 * @return void
 */
function zej_code_field( $key, $label, $settings ) {
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><textarea id="%1$s" name="zej_base_settings[%1$s]" rows="8" class="large-text code">%3$s</textarea></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_textarea( zej_field_value( $key, $settings ) )
	);
}

/**
 * Render a checkbox row with a paired hidden input for the unchecked state.
 *
 * @since 1.0.0
 *
 * @param string $key      Setting key, used for the field name and id.
 * @param string $label    Field label text.
 * @param array  $settings Current settings values.
 * @return void
 */
function zej_checkbox_field( $key, $label, $settings ) {
	printf(
		'<tr><th scope="row">%2$s</th><td><input type="hidden" name="zej_base_settings[%1$s]" value="0"><label><input type="checkbox" name="zej_base_settings[%1$s]" value="1" %3$s> Enabled</label></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		checked( 1, zej_field_value( $key, $settings ), false )
	);
}

/**
 * Render a select dropdown row.
 *
 * @since 1.0.0
 *
 * @param string   $key      Setting key, used for the field name and id.
 * @param string   $label    Field label text.
 * @param array    $settings Current settings values.
 * @param string[] $options  Map of option value to option label.
 * @return void
 */
function zej_select_field( $key, $label, $settings, $options ) {
	echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	echo '<select id="' . esc_attr( $key ) . '" name="zej_base_settings[' . esc_attr( $key ) . ']">';
	foreach ( $options as $value => $text ) {
		echo '<option value="' . esc_attr( $value ) . '" ' . selected( $value, zej_field_value( $key, $settings ), false ) . '>' . esc_html( $text ) . '</option>';
	}
	echo '</select></td></tr>';
}
