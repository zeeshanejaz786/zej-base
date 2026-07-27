<?php
/**
 * SMTP delivery configuration for outgoing mail.
 *
 * Routes wp_mail() through a configured SMTP host by tuning the PHPMailer
 * instance during phpmailer_init when SMTP is enabled in the theme settings.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'phpmailer_init',
	function ( $phpmailer ) {
		if ( ! zej_setting( 'enable_smtp' ) ) {
			return;
		}

		$host = zej_setting( 'smtp_host' );
		$user = zej_setting( 'smtp_user' );
		// Preferred home for the secret is a wp-config.php constant, which keeps it
		// out of the database entirely; the stored option is the fallback.
		$pass = ( defined( 'ZEJ_SMTP_PASS' ) && '' !== ZEJ_SMTP_PASS ) ? ZEJ_SMTP_PASS : zej_setting( 'smtp_pass' );

		if ( empty( $host ) || empty( $user ) || empty( $pass ) ) {
			return;
		}

		$phpmailer->isSMTP();
		// PHPMailer exposes PascalCase public properties as its API; they cannot be renamed.
		// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
		$phpmailer->Host       = $host;
		$phpmailer->SMTPAuth   = true;
		$phpmailer->Port       = (int) zej_setting( 'smtp_port', 465 );
		$phpmailer->Username   = $user;
		$phpmailer->Password   = $pass;
		$phpmailer->SMTPSecure = zej_setting( 'smtp_encryption', 'ssl' );
		$phpmailer->From       = zej_setting( 'smtp_from' ) ?: $user; // phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- intentional fallback to the SMTP username.
		$phpmailer->FromName   = zej_setting( 'smtp_name' ) ?: get_bloginfo( 'name' ); // phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- intentional fallback to the site name.
		// phpcs:enable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	}
);
