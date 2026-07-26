<?php
/**
 * Empty loop state.
 *
 * @package ZEJ_Base
 */

?>
<section class="empty-state">
	<h1><?php esc_html_e( 'Nothing found', 'zej-base' ); ?></h1>
	<p><?php esc_html_e( 'Try a search or return to the home page.', 'zej-base' ); ?></p>
	<?php get_search_form(); ?>
</section>
