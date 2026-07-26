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
				<?php
				wp_nav_menu(
					array(
						'container'      => false,
						'depth'          => 2,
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
