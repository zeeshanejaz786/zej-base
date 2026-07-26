<?php
/**
 * Site footer.
 *
 * @package ZEJ_Base
 */

?>
</main>
<footer class="site-footer">
	<div class="site-shell site-footer__inner">
		<p>
			<?php
			printf(
				/* translators: 1: current year, 2: site name. */
				esc_html__( '© %1$s %2$s.', 'zej-base' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Footer menu', 'zej-base' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'container'      => false,
						'depth'          => 1,
						'menu_class'     => 'footer-navigation',
						'theme_location' => 'footer',
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
