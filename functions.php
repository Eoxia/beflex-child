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
 * Get the child stylesheets that hold CSS rules, in loading order.
 *
 * - assets/css/style.min.css: compiled from assets/scss, where styles are
 *   kept in order.
 * - style.css: quick fixes written straight into the file, loaded last so
 *   that they win.
 *
 * A file with no rule (only comments, like the style.css header) is left out,
 * so that a fresh copy of the theme loads no useless file.
 *
 * @since 5.0.0
 *
 * @return string[] Paths relative to the child theme folder, keyed by handle.
 */
function beflex_child_get_stylesheets() {
	$stylesheets = array(
		'beflex-child-style' => 'assets/css/style.min.css',
		'beflex-child-fixes' => 'style.css',
	);

	foreach ( $stylesheets as $handle => $file ) {
		$path = get_stylesheet_directory() . '/' . $file;
		$css  = is_readable( $path ) ? (string) file_get_contents( $path ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.

		if ( '' === trim( preg_replace( '#/\*.*?\*/#s', '', $css ) ) ) {
			unset( $stylesheets[ $handle ] );
		}
	}

	return $stylesheets;
}

/**
 * Set up the child theme: translations and editor styles.
 *
 * @since 5.0.0
 *
 * @return void
 */
function beflex_child_setup() {
	load_child_theme_textdomain( 'beflex-child', get_stylesheet_directory() . '/languages' );

	add_editor_style( array_values( beflex_child_get_stylesheets() ) );
}
add_action( 'after_setup_theme', 'beflex_child_setup' );

/**
 * Register every block of the blocks/ folder.
 *
 * Each block is a folder holding a block.json: WordPress reads its render
 * file, stylesheet and scripts from it. With `supports.autoRegister`, the
 * block needs no JavaScript build: the editor shows its server rendering and
 * a field for each simple attribute. See AGENTS.md.
 *
 * @since 5.0.0
 *
 * @return void
 */
function beflex_child_register_blocks() {
	foreach ( glob( get_stylesheet_directory() . '/blocks/*/block.json' ) as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}
add_action( 'init', 'beflex_child_register_blocks' );

/**
 * Give the block attributes the translated labels of their labels.php file.
 *
 * WordPress does not translate the attribute labels of block.json, which name
 * the fields of the editor sidebar.
 *
 * @since 5.0.0
 *
 * @param array $metadata Metadata read from a block.json file.
 * @return array Metadata, with the attribute labels.
 */
function beflex_child_add_block_labels( $metadata ) {
	if ( empty( $metadata['file'] ) || empty( $metadata['attributes'] ) ) {
		return $metadata;
	}

	$labels_file = dirname( $metadata['file'] ) . '/labels.php';

	if ( 0 !== strpos( wp_normalize_path( $labels_file ), wp_normalize_path( get_stylesheet_directory() . '/blocks/' ) ) || ! is_readable( $labels_file ) ) {
		return $metadata;
	}

	foreach ( (array) require $labels_file as $attribute => $label ) {
		if ( isset( $metadata['attributes'][ $attribute ] ) ) {
			$metadata['attributes'][ $attribute ]['label'] = $label;
		}
	}

	return $metadata;
}
add_filter( 'block_type_metadata', 'beflex_child_add_block_labels' );

/**
 * Enqueue the child stylesheets, after the Beflex one.
 *
 * @since 5.0.0 Replaces theme_enqueue_styles() and theme_child_enqueue_style().
 *
 * @return void
 */
function beflex_child_enqueue_assets() {
	$version    = wp_get_theme()->get( 'Version' );
	$dependency = 'beflex-style';

	foreach ( beflex_child_get_stylesheets() as $handle => $file ) {
		$path = get_stylesheet_directory() . '/' . $file;

		// The file time busts the cache of fixes made without a version bump.
		wp_enqueue_style( $handle, get_stylesheet_directory_uri() . '/' . $file, array( $dependency ), $version . '.' . filemtime( $path ) );
		$dependency = $handle;
	}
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
