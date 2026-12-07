<?php
/**
 * Enquiry form (quote, contact or subscribe). Posts to admin-post.php; see inc/forms.php.
 *
 * @package forexgreylabel
 */

echo fgl_render_form( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
