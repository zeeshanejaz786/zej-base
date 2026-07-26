<?php
/**
 * Default loop content.
 *
 * @package ZEJ_Base
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-card' ); ?>>
	<header class="entry-card__header">
		<?php
		the_title(
			sprintf( '<h2 class="entry-card__title"><a href="%s">', esc_url( get_permalink() ) ),
			'</a></h2>'
		);
		?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<a class="entry-card__media" href="<?php echo esc_url( get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="entry-card__summary">
		<?php the_excerpt(); ?>
	</div>
</article>
