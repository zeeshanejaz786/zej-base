<?php
/**
 * Page template.
 *
 * @package ZEJ_Base
 */

get_header();
?>
<div class="site-shell content-stack">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php get_template_part( 'template-parts/content', 'singular' ); ?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
