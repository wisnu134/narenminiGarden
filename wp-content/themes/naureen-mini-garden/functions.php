<?php
/**
 * Naureen Mini Garden Theme — functions.php
 * Awwwards-grade performance, asset loading, and theme support.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NMG_THEME_VERSION', '2.3.1' );

require_once get_template_directory() . '/inc/data-defaults.php';
require_once get_template_directory() . '/inc/admin-panel.php';

function nmg_enqueue_assets() {
	// Google Fonts: Cormorant Garamond (Display), Plus Jakarta Sans (UI/Body), JetBrains Mono (Mono)
	wp_enqueue_style(
		'nmg-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'nmg-style',
		get_stylesheet_uri(),
		[ 'nmg-fonts' ],
		NMG_THEME_VERSION
	);

	// Lightweight vanilla JS (zero external dependencies)
	wp_enqueue_script(
		'nmg-main',
		get_template_directory_uri() . '/assets/js/main.js',
		[],
		NMG_THEME_VERSION,
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	// Remove unused WordPress block CSS on frontend for lighter payload
	if ( ! is_admin() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'nmg_enqueue_assets', 100 );

function nmg_theme_support() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	register_nav_menus( [
		'primary' => 'Menu Utama Header',
	] );
}
add_action( 'after_setup_theme', 'nmg_theme_support' );

// Performance hardening: remove unused emoji scripts, styles, and head bloat
function nmg_cleanup_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	wp_deregister_script( 'wp-embed' );
}
add_action( 'init', 'nmg_cleanup_head' );
