<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content">К содержанию</a>
<header class="masthead" id="top">
	<a class="signature" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<strong><?php echo esc_html( vg_name() ); ?></strong>
		<span><?php echo esc_html( get_theme_mod( 'vg_role', 'Videographer' ) ); ?></span>
	</a>
	<nav aria-label="Основное меню">
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-links', 'depth' => 1, 'fallback_cb' => 'vg_navigation' ) ); ?>
	</nav>
</header>
