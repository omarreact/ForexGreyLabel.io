<?php
/**
 * ForexGreyLabel block theme.
 *
 * @package forexgreylabel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FGL_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'FGL_DIR', get_template_directory() );

require FGL_DIR . '/inc/blocks.php';
require FGL_DIR . '/inc/forms.php';
require FGL_DIR . '/inc/seo.php';
require FGL_DIR . '/inc/setup.php';
require FGL_DIR . '/inc/css-isolation.php';

/**
 * Theme supports and editor styles.
 */
function fgl_setup() {
	load_theme_textdomain( 'forexgreylabel', FGL_DIR . '/languages' );
	// No 'wp-block-styles': WordPress's opinionated default block styles would fight the design (see inc/css-isolation.php).
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_editor_style( array( 'style.css', fgl_fonts_url() ) );
}
add_action( 'after_setup_theme', 'fgl_setup' );

/**
 * Google Fonts used by the design (Inter for text, Jost for headings).
 */
function fgl_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Jost:wght@500;600;700&display=swap';
}

/**
 * Front-end styles and scripts.
 */
function fgl_enqueue() {
	wp_enqueue_style( 'fgl-fonts', fgl_fonts_url(), array(), null );
	wp_enqueue_style( 'fgl-style', get_stylesheet_uri(), array(), FGL_VERSION );
	wp_enqueue_script( 'fgl-theme', get_theme_file_uri( 'assets/js/theme.js' ), array(), FGL_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'fgl_enqueue' );

/**
 * Before the page is drawn: apply the saved colour mode and mark that scripts run,
 * so the slider and fixed bars never flash in their editor layout.
 */
function fgl_head_script() {
	echo "<script>(function(d){var h=d.documentElement;h.classList.add('fgl-js');try{if(localStorage.getItem('theme')==='light'){h.classList.add('is-light');}}catch(e){}})(document);</script>\n";
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
	echo '<meta name="theme-color" content="#111313">' . "\n";
}
add_action( 'wp_head', 'fgl_head_script', 1 );

/**
 * Pattern category for the theme's section patterns.
 */
function fgl_pattern_category() {
	register_block_pattern_category( 'forexgreylabel', array( 'label' => __( 'ForexGreyLabel sections', 'forexgreylabel' ) ) );
}
add_action( 'init', 'fgl_pattern_category' );

