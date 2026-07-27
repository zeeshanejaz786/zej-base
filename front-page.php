<?php
/**
 * The template for displaying the static front page.
 *
 * @package ZEJ_Base
 */

get_header();
?>

<main class="site-main">

	<?php
	/*
	 * Homepage starter.
	 *
	 * Build project sections here. Each major section should usually have its
	 * own CSS file in assets/css/components/ or assets/css/templates/.
	 *
	 * Forms are intentionally plugin territory. Once ZEJ Forms is active, render
	 * a configured form with:
	 *
	 *     zej_render_form(1);
	 */
	?>

	<section class="hero">
		<div class="container">
			<p class="section-eyebrow">Your Tagline</p>
			<h1 class="hero-heading">Your headline goes here.</h1>
			<p class="hero-sub">Your subheading.</p>
		</div>
	</section>

</main>

<?php get_footer(); ?>
