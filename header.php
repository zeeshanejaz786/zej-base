<?php
/**
 * Site header.
 *
 * @package ZEJ_Base
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'zej-base' ); ?>
</a>
<header class="site-header">
	<div class="site-shell site-header__inner">
		<div class="site-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-brand__name" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'zej-base' ); ?>">
				<button
					class="primary-navigation__toggle"
					type="button"
					aria-controls="primary-menu"
					aria-expanded="false"
					hidden
				>
					<span aria-hidden="true">☰</span>
					<span><?php esc_html_e( 'Menu', 'zej-base' ); ?></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'container'      => false,
						'depth'          => 2,
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-navigation__list',
						'theme_location' => 'primary',
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</header>
<main id="primary" class="site-main">
