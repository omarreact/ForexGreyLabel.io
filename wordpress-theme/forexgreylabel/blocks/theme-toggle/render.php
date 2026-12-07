<?php
/**
 * Theme toggle: a sun/moon button; theme.js switches html.is-light and remembers the choice.
 *
 * @package forexgreylabel
 */

$fgl_sun  = '<svg class="fgl-toggle__sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>';
$fgl_moon = '<svg class="fgl-toggle__moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'fgl-toggle-wrap' ) ); ?>>
	<button type="button" class="fgl-toggle" data-theme-toggle aria-label="<?php esc_attr_e( 'Switch between dark and light theme', 'forexgreylabel' ); ?>" title="<?php esc_attr_e( 'Switch theme', 'forexgreylabel' ); ?>">
		<?php echo $fgl_sun . $fgl_moon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
	</button>
</div>
