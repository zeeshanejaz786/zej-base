<?php
/**
 * Not-found template.
 *
 * @package ZEJ_Base
 */

get_header();
?>
<div class="site-shell content-stack">
	<section class="empty-state">
		<h1><?php esc_html_e( 'Page not found', 'zej-base' ); ?></h1>
		<p><?php esc_html_e( 'The page may have moved. Search the site or return home.', 'zej-base' ); ?></p>
		<?php get_search_form(); ?>
		<p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Return home', 'zej-base' ); ?>
			</a>
		</p>
	</section>
</div>
<?php
get_footer();
