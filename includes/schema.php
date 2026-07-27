<?php
/**
 * Schema.org JSON-LD output and the per-page custom schema meta box.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Split a newline-separated string into an array of sanitized URLs.
 *
 * @since 1.0.0
 *
 * @param string $value Newline-separated list of URLs.
 * @return string[] Array of sanitized URLs with empty lines removed.
 */
function zej_schema_lines_to_urls( $value ) {
	$urls = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $value ) ) );
	return array_values( array_map( 'esc_url_raw', $urls ) );
}

/**
 * Output the Schema.org JSON-LD markup in the document head.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_schema_markup() {
	if ( ! zej_setting( 'enable_schema' ) ) {
		return;
	}

	if ( is_singular() ) {
		$custom = get_post_meta( get_the_ID(), '_zej_page_schema', true );
		if ( trim( $custom ) ) {
			$decoded = json_decode( $custom, true );
			if ( $decoded ) {
				echo '<script type="application/ld+json">'
					. wp_json_encode( $decoded, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP )
					. '</script>' . "\n";
			}
			return;
		}
	}

	$type = zej_setting( 'schema_type', 'Person' );
	$name = zej_setting( 'schema_name' ) ? zej_setting( 'schema_name' ) : get_bloginfo( 'name' );

	$primary = array(
		'@context'    => 'https://schema.org',
		'@type'       => $type,
		'name'        => $name,
		'url'         => home_url(),
		'description' => zej_setting( 'schema_description', get_bloginfo( 'description' ) ),
	);

	if ( 'Person' === $type && zej_setting( 'schema_job_title' ) ) {
		$primary['jobTitle'] = zej_setting( 'schema_job_title' );
	}

	if ( in_array( $type, array( 'ProfessionalService', 'LocalBusiness' ), true ) ) {
		$primary['areaServed'] = zej_setting( 'schema_area_served', 'Worldwide' );
		$primary['priceRange'] = zej_setting( 'schema_price_range', '$$' );
	}

	$same_as = zej_schema_lines_to_urls( zej_setting( 'schema_same_as' ) );
	if ( $same_as ) {
		$primary['sameAs'] = $same_as;
	}

	$schema = array( $primary );

	if ( is_single() ) {
		$schema[] = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'BlogPosting',
			'headline'      => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'        => array(
				'@type' => 'Person',
				'name'  => get_the_author(),
			),
			'url'           => get_permalink(),
		);
	}

	foreach ( apply_filters( 'zej_schema_graph', $schema ) as $item ) {
		echo '<script type="application/ld+json">'
			. wp_json_encode( $item, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP )
			. '</script>' . "\n";
	}
}
add_action( 'wp_head', 'zej_schema_markup' );

/**
 * Register the custom JSON-LD schema meta box on posts and pages.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_page_schema_meta_box() {
	if ( ! zej_setting( 'enable_schema' ) ) {
		return;
	}

	add_meta_box(
		'zej_page_schema',
		'Custom Schema (JSON-LD)',
		'zej_page_schema_meta_box_html',
		array( 'post', 'page' ),
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'zej_page_schema_meta_box' );

/**
 * Render the custom JSON-LD schema meta box markup.
 *
 * @since 1.0.0
 *
 * @param WP_Post $post The post object currently being edited.
 * @return void
 */
function zej_page_schema_meta_box_html( $post ) {
	wp_nonce_field( 'zej_page_schema_save', 'zej_page_schema_nonce' );
	$schema = get_post_meta( $post->ID, '_zej_page_schema', true );
	?>
	<p class="description">Paste valid JSON-LD for this page/post. Leave blank to use global schema settings.</p>
	<textarea name="zej_page_schema" rows="8" class="large-text code" placeholder='{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[]}'><?php echo esc_textarea( $schema ); ?></textarea>
	<?php
}

/**
 * Validate and save the per-page custom JSON-LD schema on post save.
 *
 * @since 1.0.0
 *
 * @param int $post_id The ID of the post being saved.
 * @return void
 */
function zej_page_schema_save( $post_id ) {
	if ( ! isset( $_POST['zej_page_schema_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zej_page_schema_nonce'] ) ), 'zej_page_schema_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Raw JSON-LD, validated by json_decode() below before storage; a text
	// sanitizer would corrupt valid JSON, and the output is hex-escaped on print.
	$raw = wp_unslash( $_POST['zej_page_schema'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '' === trim( $raw ) ) {
		delete_post_meta( $post_id, '_zej_page_schema' );
		return;
	}

	json_decode( $raw );
	if ( JSON_ERROR_NONE === json_last_error() ) {
		update_post_meta( $post_id, '_zej_page_schema', $raw );
	}
}
add_action( 'save_post', 'zej_page_schema_save' );
