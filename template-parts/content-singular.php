<?php
/**
 * Singular content.
 *
 * @package ZEJ_Base
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry__header">
		<?php the_title( '<h1 class="entry__title">', '</h1>' ); ?>

		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="entry__meta">
				<?php
				printf(
					/* translators: 1: post date, 2: author name. */
					esc_html__( 'Published %1$s by %2$s', 'zej-base' ),
					esc_html( get_the_date() ),
					esc_html( get_the_author() )
				);
				?>
			</p>
		<?php endif; ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__media">
			<?php
			the_post_thumbnail(
				'large',
				array(
					'fetchpriority' => 'high',
					'loading'       => 'eager',
				)
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages();
		?>
	</div>
</article>
