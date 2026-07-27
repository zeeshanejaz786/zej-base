<?php
/**
 * The theme header: opens the document and renders the site header and navigation.
 *
 * @package ZEJ_Base
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/favicon.svg' ); ?>">
	<?php /* Add Google Search Console verification meta tag here if needed */ ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
			<?php bloginfo( 'name' ); ?>
		</a>
		<nav class="site-nav">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => false,
					'items_wrap'     => '<ul class="site-nav-menu">%3$s</ul>',
					'depth'          => 1,
				)
			);
			?>
		</nav>
		<button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
			<span></span>
			<span></span>
			<span></span>
		</button>
	</div>
</header>

<div class="nav-mobile" id="navMobile">
	<nav class="nav-mobile-links">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'mobile',
				'container'      => false,
				'fallback_cb'    => false,
				'items_wrap'     => '<ul class="nav-mobile-menu">%3$s</ul>',
				'depth'          => 1,
			)
		);
		?>
	</nav>
</div>
