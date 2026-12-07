<?php
/**
 * Title: Page not found
 * Slug: forexgreylabel/hidden-404
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"fgl-section fgl-404","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull fgl-section fgl-404"><!-- wp:paragraph {"align":"center","className":"fgl-404__code"} -->
<p class="has-text-align-center fgl-404__code">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Page not found', 'forexgreylabel' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Try a search, or go back to the home page.', 'forexgreylabel' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'forexgreylabel' ); ?>","showLabel":false,"buttonText":"<?php esc_attr_e( 'Search', 'forexgreylabel' ); ?>","align":"center"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'forexgreylabel' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'forexgreylabel' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
