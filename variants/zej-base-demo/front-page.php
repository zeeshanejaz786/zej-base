<?php
/**
 * Demo front-page template.
 *
 * Existing page content always wins. The bundled demo appears only when the
 * selected front page has no content, so cleanup never requires editing PHP.
 *
 * @package ZEJ_Base_Demo
 */

get_header();
?>
<div class="demo-home">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<?php if ( trim( (string) get_the_content() ) ) : ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		<?php else : ?>
			<?php
			// Trusted block markup shipped with this child theme.
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo do_blocks( '<!-- wp:pattern {"slug":"zej-base-demo/landing-page"} /-->' );
			?>
		<?php endif; ?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
