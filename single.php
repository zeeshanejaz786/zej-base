<?php
/**
 * The template for displaying a single post.
 *
 * @package ZEJ_Base
 */

get_header();
?>

<main class="site-main">
	<section class="blog-single">
		<div class="container">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<div class="blog-single-header">
					<p class="section-eyebrow"><?php the_category( ', ' ); ?></p>
					<h1 class="blog-single-title"><?php the_title(); ?></h1>
					<p class="blog-single-date"><?php echo get_the_date( 'M d, Y' ); ?></p>
				</div>
				<div class="blog-single-content">
					<?php the_content(); ?>
				</div>
				<div class="blog-single-footer">
					<?php
					$zej_writing_page = get_page_by_path( 'writing' );
					$zej_writing_url  = $zej_writing_page ? get_permalink( $zej_writing_page ) : home_url( '/' );
					?>
					<a href="<?php echo esc_url( $zej_writing_url ); ?>" class="btn-secondary">&larr; Back to Writing</a>
				</div>
			<?php endwhile; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
