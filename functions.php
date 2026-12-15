<?php
/**
 * Beflex Child functions and definitions
 *
 * The parent theme loads its own stylesheet and script: only the child
 * assets are enqueued here.
 *
 * @link https://developer.wordpress.org/themes/advanced-topics/child-themes/
 *
 * @package Beflex_Child
 * @since 3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the child stylesheet to the block editor.
 *
 * @since 5.0.0
 *
 * @return void
 */
function beflex_child_setup() {
	add_editor_style( 'assets/css/style.min.css' );
}
add_action( 'after_setup_theme', 'beflex_child_setup' );

/**
 * Enqueue the child stylesheet, after the Beflex one.
 *
 * Nothing is loaded while the compiled stylesheet is empty.
 *
 * @since 5.0.0 Replaces theme_enqueue_styles() and theme_child_enqueue_style().
 *
 * @return void
 */
function beflex_child_enqueue_assets() {
	if ( ! filesize( get_stylesheet_directory() . '/assets/css/style.min.css' ) ) {
		return;
	}

	wp_enqueue_style(
		'beflex-child-style',
		get_stylesheet_directory_uri() . '/assets/css/style.min.css',
		array( 'beflex-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'beflex_child_enqueue_assets' );

/**
 * Save the ACF field groups as JSON in the child theme.
 *
 * @since 5.0.0 Replaces save_acf_child().
 *
 * @return string Folder of the JSON files.
 */
function beflex_child_acf_json_save_path() {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'beflex_child_acf_json_save_path' );

/**
 * Load the ACF field groups saved as JSON in the child theme.
 *
 * @since 5.0.0 Replaces load_acf_parent(): Beflex 5 has no acf-json folder.
 *
 * @param string[] $paths Folders of the JSON files.
 * @return string[] Folders of the JSON files.
 */
function beflex_child_acf_json_load_paths( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'beflex_child_acf_json_load_paths' );
