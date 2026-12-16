<?php
/**
 * Key figure block: labels of the settings shown in the editor sidebar.
 *
 * WordPress does not translate the attribute labels of block.json: they are
 * written here with __() so that translation tools find them.
 *
 * @package Beflex_Child
 * @since 5.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'value'   => __( 'Number', 'beflex-child' ),
	'prefix'  => __( 'Before the number', 'beflex-child' ),
	'suffix'  => __( 'After the number', 'beflex-child' ),
	'label'   => __( 'Label', 'beflex-child' ),
	'animate' => __( 'Count up when visible', 'beflex-child' ),
);
