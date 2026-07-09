<?php
/**
 * Nuqd — GCC Crypto Platform — theme functions.
 *
 * @package nuqd_wp
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'nuqd_wp_setup' ) ) {
	function nuqd_wp_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo' );
		add_theme_support( 'responsive-embeds' );
	}
}
add_action( 'after_setup_theme', 'nuqd_wp_setup' );

function nuqd_wp_assets() {
	$dir = get_template_directory_uri();

	// Google Fonts.
	wp_enqueue_style(
		'nuqd-wp-fonts',
		'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Main stylesheet (the real CSS).
	wp_enqueue_style(
		'nuqd-wp-main',
		$dir . '/assets/css/styles.css',
		array( 'nuqd-wp-fonts' ),
		'1.0.0'
	);

	// Theme header stylesheet (WordPress convention).
	wp_enqueue_style(
		'nuqd-wp-style',
		get_stylesheet_uri(),
		array( 'nuqd-wp-main' ),
		'1.0.0'
	);

	// Front-end JS.
	wp_enqueue_script(
		'nuqd-wp-main',
		$dir . '/assets/js/main.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'nuqd_wp_assets' );
