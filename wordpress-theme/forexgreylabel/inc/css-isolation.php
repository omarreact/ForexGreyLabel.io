<?php
/**
 * Keeps WordPress's own CSS from overriding the theme design on the site.
 *
 * 1. WordPress's opinionated default block styles ("wp-block-styles": borders on tables, separators, captions,
 *    quotes …) are not loaded at all; the theme styles those blocks itself.
 * 2. The rest of WordPress's block CSS is still needed for blocks to work (menu overlay and drop-downs, cover
 *    images, columns, galleries, embeds …). It is moved into the CSS cascade layer "wp-core". Any rule in the
 *    theme stylesheet (which is not in a layer) wins over a layered rule, whatever the selector or the order the
 *    files load in. So a caching or optimisation plugin that reorders or combines CSS can no longer change the
 *    design, and future WordPress versions cannot either.
 *
 * Global styles (theme.json and your changes in Appearance > Editor > Styles) and the layout CSS WordPress
 * writes for each block's settings (including block style variations) stay as they are, so what you set in the
 * editor keeps working.
 * The editor is not affected: it loads its own styles.
 *
 * To turn this off: add_filter( 'fgl_isolate_wordpress_css', '__return_false' ); in a child theme or plugin.
 *
 * @package forexgreylabel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether WordPress's block CSS should be layered below the theme.
 */
function fgl_isolation_enabled() {
	return ! is_admin() && apply_filters( 'fgl_isolate_wordpress_css', true );
}

/**
 * WordPress style handles that go into the layer: every block stylesheet plus the shared block library.
 *
 * @param string $handle Style handle.
 */
function fgl_is_core_block_style( $handle ) {
	if ( in_array( $handle, array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles' ), true ) ) {
		return true;
	}
	return 0 === strpos( $handle, 'wp-block-' );
}

/**
 * Absolute URL of a registered stylesheet, as WordPress itself would print it (not HTML-escaped: it goes into CSS).
 *
 * @param WP_Styles       $styles Styles registry.
 * @param _WP_Dependency  $item   The style.
 */
function fgl_style_url( $styles, $item ) {
	$src = $item->src;
	if ( ! preg_match( '|^(https?:)?//|', $src ) && ! ( $styles->content_url && 0 === strpos( $src, $styles->content_url ) ) ) {
		$src = $styles->base_url . $src;
	}
	if ( is_rtl() && isset( $item->extra['rtl'] ) && 'replace' === $item->extra['rtl'] ) {
		$suffix = isset( $item->extra['suffix'] ) ? $item->extra['suffix'] : '';
		$src    = str_replace( "{$suffix}.css", "-rtl{$suffix}.css", $src );
	}
	$ver = null === $item->ver ? '' : ( $item->ver ? $item->ver : $styles->default_version );
	if ( $ver ) {
		$src = add_query_arg( 'ver', $ver, $src );
	}
	return apply_filters( 'style_loader_src', $src, $item->handle );
}

/**
 * Move WordPress's block CSS into the "wp-core" layer. Runs right before the styles are printed, after WordPress
 * has decided which block styles to inline.
 */
function fgl_layer_core_styles() {
	if ( ! fgl_isolation_enabled() ) {
		return;
	}
	$styles = wp_styles();
	foreach ( $styles->registered as $handle => $item ) {
		if ( ! fgl_is_core_block_style( $handle ) || in_array( $handle, $styles->done, true ) || ! empty( $item->extra['fgl_layered'] ) ) {
			continue;
		}
		$after = isset( $item->extra['after'] ) ? (array) $item->extra['after'] : array();
		$css   = array();
		if ( $item->src && is_string( $item->src ) ) {
			// A linked file: import it into the layer (the inline <style> then replaces the <link>).
			$css[]     = '@import url("' . esc_url_raw( fgl_style_url( $styles, $item ) ) . '") layer(wp-core);';
			$item->src = false;
		}
		if ( $after ) {
			// @charset is only allowed at the very start of a stylesheet, never inside a layer block.
			$css[] = '@layer wp-core{' . preg_replace( '/@charset\s+["\'][^"\']*["\']\s*;/i', '', implode( "\n", $after ) ) . '}';
		}
		if ( $css ) {
			$item->extra['after'] = $css;
		}
		$item->extra['fgl_layered'] = true;
	}
}
add_action( 'wp_head', 'fgl_layer_core_styles', 7 );   // after wp_maybe_inline_styles (1), before wp_print_styles (8).
add_action( 'wp_footer', 'fgl_layer_core_styles', 7 ); // styles enqueued late are printed in the footer.

/**
 * Declare the layers first: the theme's own base resets lie below WordPress's block CSS, which lies below the
 * rest of the theme stylesheet (unlayered).
 */
function fgl_declare_layers() {
	if ( fgl_isolation_enabled() ) {
		echo "<style id=\"fgl-layers\">@layer fgl-base, wp-core;</style>\n";
	}
}
add_action( 'wp_head', 'fgl_declare_layers', 0 );
