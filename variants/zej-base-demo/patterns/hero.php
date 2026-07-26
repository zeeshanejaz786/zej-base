<?php
/**
 * Title: Dark editorial hero
 * Slug: zej-base-demo/hero
 * Categories: zej-base-demo, banner
 * Description: A high-contrast hero with a clear eyebrow, heading, description, and action.
 * Viewport Width: 1440
 *
 * @package ZEJ_Base_Demo
 */

?>
<!-- wp:group {"align":"full","className":"demo-section demo-section--navy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull demo-section demo-section--navy">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide">
		<p class="demo-eyebrow"><?php esc_html_e( 'Your short category', 'zej-base-demo' ); ?></p>
		<h2 class="wp-block-heading demo-title"><?php esc_html_e( 'A clear promise belongs here.', 'zej-base-demo' ); ?></h2>
		<p class="demo-lead"><?php esc_html_e( 'Use one sentence to explain who this is for and what changes for them.', 'zej-base-demo' ); ?></p>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
