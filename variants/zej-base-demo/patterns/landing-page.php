<?php
/**
 * Title: Demo landing page
 * Slug: zej-base-demo/landing-page
 * Categories: zej-base-demo, featured
 * Description: A complete neutral landing page assembled from removable demo sections.
 * Viewport Width: 1440
 *
 * @package ZEJ_Base_Demo
 */

?>
<!-- wp:group {"align":"full","className":"demo-section demo-section--navy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull demo-section demo-section--navy">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"demo-eyebrow"} -->
		<p class="demo-eyebrow"><?php esc_html_e( 'A useful starting point', 'zej-base-demo' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"className":"demo-title"} -->
		<h1 class="wp-block-heading demo-title"><?php esc_html_e( 'Build the site your idea deserves.', 'zej-base-demo' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"demo-lead"} -->
		<p class="demo-lead"><?php esc_html_e( 'Replace this copy, choose your colors, and keep the accessible structure underneath.', 'zej-base-demo' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"className":"demo-actions"} -->
		<div class="wp-block-buttons demo-actions">
			<!-- wp:button {"className":"demo-button"} -->
			<div class="wp-block-button demo-button"><a class="wp-block-button__link wp-element-button" href="#demo-services"><?php esc_html_e( 'Explore the layout', 'zej-base-demo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"demo-services","align":"full","className":"demo-section demo-section--sky","layout":{"type":"constrained"}} -->
<div id="demo-services" class="wp-block-group alignfull demo-section demo-section--sky">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"demo-eyebrow"} -->
		<p class="demo-eyebrow"><?php esc_html_e( 'Three clear steps', 'zej-base-demo' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'A structure you can make your own', 'zej-base-demo' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:group {"className":"demo-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group demo-grid">
			<!-- wp:group {"className":"demo-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group demo-card"><p class="demo-card__number">1</p><h3><?php esc_html_e( 'Set the message', 'zej-base-demo' ); ?></h3><p><?php esc_html_e( 'Start with the one result your visitor needs to understand.', 'zej-base-demo' ); ?></p></div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"demo-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group demo-card"><p class="demo-card__number">2</p><h3><?php esc_html_e( 'Shape the proof', 'zej-base-demo' ); ?></h3><p><?php esc_html_e( 'Use real outcomes, useful details, and the words your customers use.', 'zej-base-demo' ); ?></p></div>
			<!-- /wp:group -->
			<!-- wp:group {"className":"demo-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group demo-card"><p class="demo-card__number">3</p><h3><?php esc_html_e( 'Make action obvious', 'zej-base-demo' ); ?></h3><p><?php esc_html_e( 'Give every page one clear next step and remove the rest.', 'zej-base-demo' ); ?></p></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"demo-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull demo-section">
	<!-- wp:quote {"align":"wide","className":"demo-quote"} -->
	<blockquote class="wp-block-quote alignwide demo-quote"><p><?php esc_html_e( 'Replace this sample with one short, specific statement from a real customer.', 'zej-base-demo' ); ?></p><cite><?php esc_html_e( 'Customer name, Company', 'zej-base-demo' ); ?></cite></blockquote>
	<!-- /wp:quote -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"demo-section demo-section--navy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull demo-section demo-section--navy">
	<!-- wp:group {"align":"wide","className":"demo-cta","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide demo-cta">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Ready to replace the demo?', 'zej-base-demo' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"demo-button"} -->
			<div class="wp-block-button demo-button"><a class="wp-block-button__link wp-element-button" href="#primary"><?php esc_html_e( 'Start editing', 'zej-base-demo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
