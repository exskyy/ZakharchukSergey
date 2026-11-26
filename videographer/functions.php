<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/projects.php';
require_once __DIR__ . '/inc/settings.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'gallery', 'caption' ) );
	register_nav_menu( 'primary', 'Основная навигация' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'videographer', get_stylesheet_uri(), array(), $version );
	if ( is_front_page() ) {
		wp_enqueue_script( 'videographer-player', get_theme_file_uri( 'assets/js/player.js' ), array(), $version, true );
	}
} );

// На чистой установке навигация работает сразу после активации темы.
add_action( 'after_switch_theme', function () {
	foreach ( array( 'about' => 'About', 'contact' => 'Contact' ) as $slug => $title ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => $slug,
				'post_title'  => $title,
			) );
		}
	}
} );

function vg_section_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

function vg_navigation() {
	$links = array( 'Work' => home_url( '/' ), 'About' => vg_section_url( 'about' ), 'Contact' => vg_section_url( 'contact' ) );
	echo '<ul class="nav-links">';
	foreach ( $links as $label => $url ) {
		if ( $url ) {
			$active = 'Work' === $label ? is_front_page() : is_page( strtolower( $label ) );
			printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $url ), $active ? ' aria-current="page"' : '', esc_html( $label ) );
		}
	}
	echo '</ul>';
}
