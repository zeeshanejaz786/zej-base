<?php
/**
 * Security hardening: response headers, CSP, XML-RPC and REST restrictions,
 * login rate limiting, and author-enumeration blocking.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'send_headers',
	function () {
		if ( is_admin() || ! zej_setting( 'security_headers' ) ) {
			return;
		}

		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );

		$csp_mode = zej_setting( 'csp_mode', 'basic' );
		if ( 'basic' === $csp_mode ) {
			// NOTE (m16): the "basic" policy keeps 'unsafe-inline' for script-src and
			// style-src so inline theme/plugin scripts and styles keep working. This
			// materially weakens the XSS protection a CSP is meant to provide — an
			// injected inline <script> is still allowed. Use 'strict' (or a nonce/hash
			// based policy) once the front end is free of inline JS/CSS.
			header( "Content-Security-Policy: default-src 'self' https: data:; script-src 'self' 'unsafe-inline' https:; style-src 'self' 'unsafe-inline' https:; img-src 'self' data: https:; font-src 'self' data: https:; connect-src 'self' https:;" );
		} elseif ( 'strict' === $csp_mode ) {
			header( "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self'; connect-src 'self';" );
		}
	}
);

// m17: these run at include time in the base theme, before plugins have had a
// chance to register their own filters on the zej_setting() defaults. Deferring
// to after_setup_theme lets plugins filter the defaults first. Every call below
// only registers filters / defines a constant, so the later firing time does not
// change behaviour (after_setup_theme still fires for xmlrpc.php and REST loads).
add_action(
	'after_setup_theme',
	function () {

		if ( zej_setting( 'disable_file_edit' ) && ! defined( 'DISALLOW_FILE_EDIT' ) ) {
			define( 'DISALLOW_FILE_EDIT', true );
		}

		if ( zej_setting( 'hide_wp_version' ) ) {
			remove_action( 'wp_head', 'wp_generator' );
			add_filter( 'the_generator', '__return_empty_string' );
		}

		if ( zej_setting( 'disable_xmlrpc' ) ) {
			add_filter( 'xmlrpc_enabled', '__return_false' );

			// M4: xmlrpc_enabled alone still leaves the pingback methods reachable,
			// which can be abused for reflection/DDoS amplification and internal
			// port scanning. Remove the pingback methods outright and stop
			// advertising the endpoint via the X-Pingback response header.
			add_filter(
				'xmlrpc_methods',
				function ( $methods ) {
					unset( $methods['pingback.ping'] );
					unset( $methods['pingback.extensions.getPingbacks'] );
					return $methods;
				}
			);

			add_filter(
				'wp_headers',
				function ( $headers ) {
					unset( $headers['X-Pingback'] );
					return $headers;
				}
			);
		}
	}
);

// M6: restrict the REST API for logged-out visitors, but as an allow-list rather
// than a blanket block. A blanket 401 breaks oEmbed (other sites embedding this
// one) and any route a site legitimately exposes publicly.
add_filter(
	'rest_authentication_errors',
	function ( $result ) {
		if ( ! zej_setting( 'restrict_rest' ) ) {
			return $result;
		}
		if ( ! empty( $result ) ) {
			return $result;
		}

		if ( is_user_logged_in() ) {
			return $result;
		}

		// Resolve the current REST route path. The rest_route query var is the most
		// reliable source inside this filter; fall back to the raw request path.
		$route = '';
		if ( isset( $GLOBALS['wp'] ) && isset( $GLOBALS['wp']->query_vars['rest_route'] ) ) {
			$route = (string) $GLOBALS['wp']->query_vars['rest_route'];
		}
		if ( '' === $route && isset( $_SERVER['REQUEST_URI'] ) ) {
			$route = (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
		}

		// Public allow-list. oEmbed must stay reachable; sites can extend this via
		// the filter to whitelist their own explicitly public routes.
		$public_patterns = apply_filters(
			'zej_rest_public_routes',
			array(
				'#/oembed/#',
			)
		);

		foreach ( $public_patterns as $pattern ) {
			if ( '' !== $route && preg_match( $pattern, $route ) ) {
				return $result;
			}
		}

		return new WP_Error( 'rest_not_logged_in', 'REST API restricted.', array( 'status' => 401 ) );
	}
);

// M6: also unset the users route for logged-out visitors so the REST API cannot
// be used to enumerate account names / author slugs, independent of the
// allow-list above. Ported from the hardened zeeshanejaz-theme fork.
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}

		foreach ( array_keys( $endpoints ) as $route ) {
			if ( preg_match( '#^/wp/v2/users(?:/|$)#', $route ) ) {
				unset( $endpoints[ $route ] );
			}
		}

		return $endpoints;
	}
);

// M5: brute-force login limiter.
// We deliberately read only REMOTE_ADDR and never X-Forwarded-For, which a
// client can trivially spoof to bypass or poison the limiter. The known
// trade-off is that behind a reverse proxy every client shares one REMOTE_ADDR,
// so an IP-only bucket would lock out all users at once (self-DoS). To reduce
// that collateral lockout we key the bucket on IP + username. The correct
// long-term fix is a documented trusted-proxy resolution: read the forwarded
// header ONLY when the connecting REMOTE_ADDR is a known/whitelisted proxy.
if ( zej_setting( 'limit_login' ) ) {

	// Shared key: per IP + username so one attacked account does not lock out
	// every other user sharing a proxy IP.
	$zej_login_bucket = function ( $username ) {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		return 'zej_login_attempts_' . md5( $ip . '|' . strtolower( (string) $username ) );
	};

	// Gate: block once the bucket is exhausted. This filter runs for the
	// wp-login form path AND for REST/application-password auth (both pass
	// through the authenticate filter), so the block covers all of them.
	add_filter(
		'authenticate',
		function ( $user, $username, $password ) use ( $zej_login_bucket ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- required callback signature.
			if ( ! zej_setting( 'limit_login' ) ) {
				return $user;
			}
			if ( empty( $username ) ) {
				return $user;
			}

			$transient = $zej_login_bucket( $username );
			$attempts  = get_transient( $transient );

			if ( $attempts && $attempts >= 5 ) {
				return new WP_Error( 'too_many_attempts', 'Too many login attempts. Try again in 15 minutes.' );
			}

			return $user;
		},
		30,
		3
	);

	// Count a failure against the bucket.
	$zej_login_fail = function ( $username ) use ( $zej_login_bucket ) {
		$transient = $zej_login_bucket( $username );
		$attempts  = get_transient( $transient );
		set_transient( $transient, ( $attempts ? $attempts + 1 : 1 ), 15 * MINUTE_IN_SECONDS );
	};

	// wp_login_failed covers the wp-login form path.
	add_action( 'wp_login_failed', $zej_login_fail );

	// application_password_failed_authentication covers REST / application
	// password auth, which never fires wp_login_failed. The action passes a
	// WP_Error, not the username, so recover it from the Basic auth header.
	add_action(
		'application_password_failed_authentication',
		function ( $error ) use ( $zej_login_fail ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- required callback signature.
			$username = isset( $_SERVER['PHP_AUTH_USER'] ) ? sanitize_text_field( wp_unslash( $_SERVER['PHP_AUTH_USER'] ) ) : '';
			if ( '' !== $username ) {
				$zej_login_fail( $username );
			}
		}
	);

	// Clear the bucket on a successful login.
	add_action(
		'wp_login',
		function ( $user_login ) use ( $zej_login_bucket ) {
			delete_transient( $zej_login_bucket( $user_login ) );
		}
	);
}

add_action(
	'init',
	function () {
		if ( zej_setting( 'remove_x_powered_by' ) ) {
			header_remove( 'X-Powered-By' );
		}

		// M7: block ?author=N enumeration on the front end only. Previously this
		// fired on REST too (redirecting /wp-json/wp/v2/posts?author=N) and on ajax.
		// Scope it to real front-end, logged-out page loads and use a permanent 301.
		if ( zej_setting( 'disable_author_enum' )
		&& ! is_admin()
		&& ! wp_doing_ajax()
		&& ! ( defined( 'REST_REQUEST' ) && REST_REQUEST )
		&& ! is_user_logged_in()
		&& isset( $_REQUEST['author'] ) ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	}
);
