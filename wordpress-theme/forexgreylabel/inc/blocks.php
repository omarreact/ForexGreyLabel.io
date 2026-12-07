<?php
/**
 * Custom blocks (theme toggle, enquiry form) and block styles.
 *
 * @package forexgreylabel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editor script shared by both custom blocks (plain JavaScript, no build step).
 */
function fgl_register_editor_script() {
	wp_register_script(
		'fgl-editor-blocks',
		get_theme_file_uri( 'assets/js/editor-blocks.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
		FGL_VERSION,
		true
	);
}
add_action( 'init', 'fgl_register_editor_script', 5 );

/**
 * Blocks from blocks/<name>/block.json.
 */
function fgl_register_blocks() {
	foreach ( array( 'theme-toggle', 'form' ) as $fgl_block ) {
		register_block_type( FGL_DIR . '/blocks/' . $fgl_block );
	}
}
add_action( 'init', 'fgl_register_blocks' );

/**
 * Block styles used by the design. Editors can apply them to any block of the same type.
 */
function fgl_register_block_styles() {
	$styles = array(
		'core/group'     => array( 'fgl-card' => __( 'Card', 'forexgreylabel' ) ),
		'core/paragraph' => array( 'fgl-eyebrow' => __( 'Tagline', 'forexgreylabel' ) ),
		'core/list'      => array( 'fgl-checks' => __( 'Check marks', 'forexgreylabel' ) ),
		'core/image'     => array(
			'fgl-icon'  => __( 'Round icon', 'forexgreylabel' ),
			'fgl-frame' => __( 'Photo frame', 'forexgreylabel' ),
		),
		'core/table'     => array( 'fgl-table' => __( 'Brand table', 'forexgreylabel' ) ),
	);
	foreach ( $styles as $block => $list ) {
		foreach ( $list as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'fgl_register_block_styles' );
