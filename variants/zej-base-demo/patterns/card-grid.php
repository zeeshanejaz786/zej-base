<?php
/**
 * Title: Three-card process
 * Slug: zej-base-demo/card-grid
 * Categories: zej-base-demo, services
 * Description: Three equal-height cards with neutral placeholder content.
 * Viewport Width: 1200
 *
 * @package ZEJ_Base_Demo
 */

?>
<!-- wp:group {"align":"wide","className":"demo-grid","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide demo-grid">
	<div class="wp-block-group demo-card"><p class="demo-card__number">1</p><h3><?php esc_html_e( 'Discover', 'zej-base-demo' ); ?></h3><p><?php esc_html_e( 'Define the audience, the problem, and the result.', 'zej-base-demo' ); ?></p></div>
	<div class="wp-block-group demo-card"><p class="demo-card__number">2</p><h3><?php esc_html_e( 'Build', 'zej-base-demo' ); ?></h3><p><?php esc_html_e( 'Create the smallest complete path to that result.', 'zej-base-demo' ); ?></p></div>
	<div class="wp-block-group demo-card"><p class="demo-card__number">3</p><h3><?php esc_html_e( 'Improve', 'zej-base-demo' ); ?></h3><p><?php esc_html_e( 'Measure real use and refine what matters.', 'zej-base-demo' ); ?></p></div>
</div>
<!-- /wp:group -->
