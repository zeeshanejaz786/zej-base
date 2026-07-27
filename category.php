<?php
/**
 * The template for displaying category archive pages.
 *
 * @package ZEJ_Base
 */

get_header();
?>

<main class="site-main">
	<section class="blog-archive">
		<div class="container">
			<div class="blog-archive-header">
				<p class="section-eyebrow">Category</p>
				<h1 class="blog-archive-heading"><?php single_cat_title(); ?></h1>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="blog-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article class="blog-card">
							<div class="blog-card-meta">
								<span class="blog-card-date"><?php echo esc_html( get_the_date( 'M d, Y' ) ); ?></span>
							</div>
							<a href="<?php the_permalink(); ?>" class="blog-card-link">
								<span class="blog-card-read">Read &rarr;</span>
								<h2 class="blog-card-title"><?php the_title(); ?></h2>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<p class="blog-empty">No posts in this category yet.</p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
