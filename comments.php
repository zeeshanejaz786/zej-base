<?php
/**
 * Comments template.
 *
 * @package ZEJ_Base
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comment_count = get_comments_number();

			printf(
				/* translators: %s: number of comments. */
				esc_html( _n( '%s comment', '%s comments', $comment_count, 'zej-base' ) ),
				esc_html( number_format_i18n( $comment_count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'avatar_size' => 48,
					'short_ping'  => true,
					'style'       => 'ol',
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() ) {
		?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'zej-base' ); ?></p>
		<?php
	}

	comment_form();
	?>
</section>
