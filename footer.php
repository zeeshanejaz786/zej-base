<?php
/**
 * The theme footer: renders the site footer and closes the document.
 *
 * @package ZEJ_Base
 */

?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-left">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-name">
					<?php bloginfo( 'name' ); ?>
				</a>
				<p class="footer-copy">
					<?php
					$footer_text = zej_setting( 'footer_text' );
					// phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- intentional default fallback when no footer text is set.
					echo esc_html( $footer_text ?: '© ' . wp_date( 'Y' ) . '. All rights reserved.' );
					?>
				</p>
			</div>
			<div class="footer-right">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'items_wrap'     => '<ul class="footer-menu">%3$s</ul>',
						'depth'          => 1,
					)
				);
				?>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
