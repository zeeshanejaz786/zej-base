<?php
/**
 * SEO output: meta description, Open Graph, Twitter cards, document title, and
 * per-post SEO overrides.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the SEO settings meta box on posts and pages.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_seo_meta_box() {
	if ( ! zej_setting( 'enable_seo' ) ) {
		return;
	}
	add_meta_box( 'zej_seo', 'SEO Settings', 'zej_seo_meta_box_html', array( 'post', 'page' ), 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'zej_seo_meta_box' );

/**
 * Render the SEO settings meta box markup.
 *
 * @since 1.0.0
 *
 * @param WP_Post $post The post object currently being edited.
 * @return void
 */
function zej_seo_meta_box_html( $post ) {
	wp_nonce_field( 'zej_seo_save', 'zej_seo_nonce' );
	$title = get_post_meta( $post->ID, '_zej_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_zej_seo_description', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="zej_seo_title">SEO Title</label></th>
			<td>
				<input type="text" id="zej_seo_title" name="zej_seo_title" value="<?php echo esc_attr( $title ); ?>" style="width:100%" placeholder="Leave blank to use default">
				<p class="description">Recommended: 50-60 characters.</p>
			</td>
		</tr>
		<tr>
			<th><label for="zej_seo_description">Meta Description</label></th>
			<td>
				<textarea id="zej_seo_description" name="zej_seo_description" rows="3" style="width:100%" placeholder="Leave blank to use default"><?php echo esc_textarea( $desc ); ?></textarea>
				<p class="description">Recommended: 150-160 characters.</p>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save the per-post SEO title and description meta on post save.
 *
 * @since 1.0.0
 *
 * @param int $post_id The ID of the post being saved.
 * @return void
 */
function zej_seo_save_meta( $post_id ) {
	if ( ! isset( $_POST['zej_seo_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zej_seo_nonce'] ) ), 'zej_seo_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_zej_seo_title', sanitize_text_field( wp_unslash( $_POST['zej_seo_title'] ?? '' ) ) );
	update_post_meta( $post_id, '_zej_seo_description', sanitize_textarea_field( wp_unslash( $_POST['zej_seo_description'] ?? '' ) ) );
}
add_action( 'save_post', 'zej_seo_save_meta' );

/**
 * Resolve the canonical URL for the current request context.
 *
 * @since 1.0.0
 *
 * @return string The canonical URL for the current view.
 */
function zej_current_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_home() ) {
		$blog_page = (int) get_option( 'page_for_posts' );
		return $blog_page ? get_permalink( $blog_page ) : home_url( '/' );
	}

	if ( is_singular() ) {
		$permalink = get_permalink( get_queried_object_id() );
		return $permalink ? $permalink : home_url( '/' );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term_link = get_term_link( get_queried_object() );
		return is_wp_error( $term_link ) ? home_url( '/' ) : $term_link;
	}

	if ( is_post_type_archive() ) {
		$archive_link = get_post_type_archive_link( get_post_type() );
		return $archive_link ? $archive_link : home_url( '/' );
	}

	return home_url( '/' );
}

/**
 * Build the default SEO values for the current view, applying per-post overrides.
 *
 * @since 1.0.0
 *
 * @return array {
 *     Resolved SEO values for the current request.
 *
 *     @type string $title The resolved page title.
 *     @type string $desc  The resolved meta description.
 *     @type string $image The resolved Open Graph image URL.
 *     @type string $url   The canonical URL for the current view.
 * }
 */
function zej_seo_defaults() {
	$site_name = get_bloginfo( 'name' );

	if ( is_front_page() ) {
		$title = $site_name;
		$desc  = zej_setting( 'default_meta_desc', get_bloginfo( 'description' ) );
	} elseif ( is_home() ) {
		$title = 'Blog - ' . $site_name;
		$desc  = 'Latest articles from ' . $site_name;
	} elseif ( is_category() ) {
		$title = single_cat_title( '', false ) . ' - ' . $site_name;
		$desc  = 'Articles about ' . strtolower( single_cat_title( '', false ) );
	} elseif ( is_singular() ) {
		$title = get_the_title() . ' - ' . $site_name;
		$desc  = has_excerpt()
			? wp_strip_all_tags( get_the_excerpt() )
			: wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30 );
	} else {
		$title = $site_name;
		$desc  = zej_setting( 'default_meta_desc', get_bloginfo( 'description' ) );
	}

	// Only read per-post SEO overrides on singular views. On archives the global
	// $post is the first post in the loop, whose custom meta would otherwise
	// hijack the archive's own title/description.
	$queried_id   = is_singular() ? get_queried_object_id() : 0;
	$custom_title = $queried_id ? get_post_meta( $queried_id, '_zej_seo_title', true ) : '';
	$custom_desc  = $queried_id ? get_post_meta( $queried_id, '_zej_seo_description', true ) : '';

	return array(
		'title' => $custom_title ? $custom_title : $title,
		'desc'  => $custom_desc ? $custom_desc : $desc,
		'image' => zej_setting( 'default_og_image' ) ? zej_setting( 'default_og_image' ) : get_template_directory_uri() . '/screenshot.png',
		'url'   => zej_current_url(),
	);
}

/**
 * Output the SEO, Open Graph, and Twitter card meta tags in the document head.
 *
 * @since 1.0.0
 *
 * @return void
 */
function zej_seo_meta() {
	if ( ! zej_setting( 'enable_seo' ) ) {
		return;
	}

	$meta      = zej_seo_defaults();
	$site_name = get_bloginfo( 'name' );
	?>
	<meta name="description" content="<?php echo esc_attr( $meta['desc'] ); ?>">

	<?php if ( zej_setting( 'enable_open_graph' ) ) : ?>
		<meta property="og:type" content="<?php echo is_singular( 'post' ) ? 'article' : 'website'; ?>">
		<meta property="og:title" content="<?php echo esc_attr( $meta['title'] ); ?>">
		<meta property="og:description" content="<?php echo esc_attr( $meta['desc'] ); ?>">
		<meta property="og:url" content="<?php echo esc_url( $meta['url'] ); ?>">
		<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
		<meta property="og:image" content="<?php echo esc_url( $meta['image'] ); ?>">
	<?php endif; ?>

	<?php if ( zej_setting( 'enable_twitter' ) ) : ?>
		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:title" content="<?php echo esc_attr( $meta['title'] ); ?>">
		<meta name="twitter:description" content="<?php echo esc_attr( $meta['desc'] ); ?>">
		<meta name="twitter:image" content="<?php echo esc_url( $meta['image'] ); ?>">
	<?php endif; ?>
	<?php
}
add_action( 'wp_head', 'zej_seo_meta' );

add_filter(
	'document_title_parts',
	function ( $title ) {
		if ( ! zej_setting( 'enable_seo' ) ) {
			return $title;
		}

		// Guard per-post overrides to singular views so archive titles are not
		// hijacked by the first post in the loop (see zej_seo_defaults).
		$queried_id = is_singular() ? get_queried_object_id() : 0;
		$custom     = $queried_id ? get_post_meta( $queried_id, '_zej_seo_title', true ) : '';
		if ( $custom ) {
			$title['title'] = $custom;
			unset( $title['tagline'], $title['site'] );
		}
		return $title;
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '-';
	}
);
