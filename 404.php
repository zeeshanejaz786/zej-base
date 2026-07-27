<?php
/**
 * The template for displaying 404 (not found) pages.
 *
 * @package ZEJ_Base
 */

get_header();
?>

<main class="site-main">
	<section class="error-404">
		<div class="container">
			<p class="section-eyebrow">404</p>
			<h1 class="error-heading">This page does not exist.</h1>
			<p class="error-sub">It may have moved, or you may have followed a broken link.</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">Back to Home</a>
		</div>
	</section>
</main>

<?php get_footer(); ?>
