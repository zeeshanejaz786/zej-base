<?php
/**
 * Search form.
 *
 * @package ZEJ_Base
 */

$zej_base_search_id = wp_unique_id( 'zej-base-search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $zej_base_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'zej-base' ); ?>
	</label>
	<input
		id="<?php echo esc_attr( $zej_base_search_id ); ?>"
		type="search"
		class="search-field"
		placeholder="<?php echo esc_attr_x( 'Search …', 'placeholder', 'zej-base' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	>
	<button type="submit" class="search-submit">
		<?php esc_html_e( 'Search', 'zej-base' ); ?>
	</button>
</form>
