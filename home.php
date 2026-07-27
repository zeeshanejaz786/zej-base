<?php
/**
 * The template for displaying the blog posts index.
 *
 * @package ZEJ_Base
 */

get_header();
?>

<main class="site-main">
	<section class="blog-archive">
		<div class="container">
			<div class="blog-archive-header">
				<p class="section-eyebrow">Writing</p>
				<h1 class="blog-archive-heading">Thoughts and articles.</h1>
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
								<span class="blog-card-category"><?php the_category( ', ' ); ?></span>
							</div>
							<a href="<?php the_permalink(); ?>" class="blog-card-link">
								<span class="blog-card-read">Read &rarr;</span>
								<h2 class="blog-card-title"><?php the_title(); ?></h2>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
				<div class="blog-pagination">
					<?php the_posts_pagination(); ?>
				</div>
			<?php else : ?>
				<p class="blog-empty">No posts yet. Check back soon.</p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
