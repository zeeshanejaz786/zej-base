<?php
/**
 * Archive template.
 *
 * @package ZEJ_Base
 */

get_header();
?>
<div class="site-shell content-stack">
	<header class="archive-header">
		<?php the_archive_title( '<h1 class="archive-header__title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="archive-header__description">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
