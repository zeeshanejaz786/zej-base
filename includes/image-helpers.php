<?php
/**
 * ZEJ Base image helpers.
 *
 * Backfills accessible alt text on attachment images from human-written
 * captions or descriptions only.
 *
 * @package ZEJ_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ── Auto Alt Text ─────────────────────────────────────────
// Only backfill alt text from a real, human-written caption or description.
// The attachment title and filename are never used: they produce junk alt
// like "Img 20240115". A non-empty alt is always left untouched, and an image
// with no caption/description keeps its empty alt="" so decorative images stay
// decorative for assistive technology.
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment ) {
		// Respect any alt text already resolved by core or another filter.
		if ( ! empty( $attr['alt'] ) ) {
			return $attr;
		}

		$caption     = wp_get_attachment_caption( $attachment->ID ); // Stored in post_excerpt.
		$description = isset( $attachment->post_content ) ? $attachment->post_content : '';

		if ( ! empty( $caption ) ) {
			$attr['alt'] = trim( wp_strip_all_tags( $caption ) );
		} elseif ( ! empty( $description ) ) {
			$attr['alt'] = trim( wp_strip_all_tags( $description ) );
		}
		// No caption or description: leave the empty alt in place (decorative).

		return $attr;
	},
	10,
	2
);
