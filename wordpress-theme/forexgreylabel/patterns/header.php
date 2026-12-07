<?php
/**
 * Title: Header
 * Slug: forexgreylabel/header
 * Categories: header
 * Block Types: core/template-part/header
 */
?>
<!-- wp:group {"align":"full","className":"fgl-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull fgl-header"><!-- wp:group {"align":"wide","className":"fgl-header__inner","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide fgl-header__inner"><!-- wp:group {"className":"fgl-logo","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group fgl-logo"><!-- wp:image {"width":"36px","height":"36px","linkDestination":"custom","className":"fgl-logo__mark"} -->
<figure class="wp-block-image is-resized fgl-logo__mark"><a href="<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/"><img src="<?php echo esc_url( get_theme_file_uri() ); ?>/assets/images/logo-mark.svg" alt="ForexGreyLabel.io" style="width:36px;height:36px"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"fgl-logo__text"} -->
<p class="fgl-logo__text"><a href="<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/">Forex<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">Grey</mark>Label</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:navigation {"className":"fgl-nav","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Home","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-submenu {"label":"About","kind":"custom","isTopLevelItem":true} -->
<!-- wp:navigation-link {"label":"About Us","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/about-us/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Why Choose Us","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/about-us/why-choose-us/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Client Testimonials","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/about-us/testimonials/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Solutions","kind":"custom","isTopLevelItem":true} -->
<!-- wp:navigation-submenu {"label":"Forex White Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-white-label/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"MT4 White Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-white-label/mt4-white-label/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"MT5 White Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-white-label/mt5-white-label/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"White Label Pricing","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-white-label/pricing/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"White Label vs Grey Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-white-label/vs-grey-label/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Forex Grey Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-grey-label/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"MT4 Grey Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-grey-label/mt4-grey-label/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"MT5 Grey Label","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-grey-label/mt5-grey-label/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Grey Label Pricing","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-grey-label/pricing/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Upgrade Grey Label to Admin License","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-grey-label/upgrade-to-admin/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"MT4 / MT5 Admin License","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/mt-admin-license/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"MT4 Admin License","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/mt-admin-license/mt4-admin/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"MT5 Admin License","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/mt-admin-license/mt5-admin/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Forex Broker Turnkey","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-broker-turnkey/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Turnkey Packages","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-broker-turnkey/packages/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Launch in 2 Days (Process)","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-broker-turnkey/how-it-works/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Technology","kind":"custom","isTopLevelItem":true} -->
<!-- wp:navigation-submenu {"label":"Forex Liquidity","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-liquidity/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"A-Book / B-Book / Hybrid","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-liquidity/a-book-b-book/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Liquidity Bridge","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-liquidity/liquidity-bridge/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Prime of Prime (PoP)","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-liquidity/prime-of-prime/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Fx CRM | TradeRoom","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-crm/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Trader's Room (Client Portal)","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-crm/traders-room/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"IB / Affiliate Portal","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-crm/ib-portal/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Back Office \u0026amp; Admin Panel","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-crm/back-office/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"KYC \u0026amp; Compliance Module","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-crm/kyc/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Deposit / Withdrawal Automation","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-crm/payments-automation/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Trading Platforms","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/trading-platforms/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Web Trader","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/trading-platforms/web-trader/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Mobile Trading App (iOS / Android)","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/trading-platforms/mobile-app/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Desktop Platform","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/trading-platforms/desktop/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Tools for Brokers","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/tools-for-brokers/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"MT4 / MT5 Plugins","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/tools-for-brokers/mt-plugins/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Risk Management Tools","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/tools-for-brokers/risk-management/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Payment Gateways (PSPs)","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/tools-for-brokers/payment-gateways/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Reports \u0026amp; Analytics","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/tools-for-brokers/reports/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Copy Trading / PAMM / MAM","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/tools-for-brokers/copy-trading/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Services","kind":"custom","isTopLevelItem":true} -->
<!-- wp:navigation-submenu {"label":"Fx Company \u0026amp; License","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-company-license/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Offshore Company Formation","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-company-license/company-formation/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Forex License Options","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-company-license/license-options/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Bank \u0026amp; Merchant Account Support","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/forex-company-license/bank-merchant-account/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"Branding \u0026amp; Marketing","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/branding-marketing/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Forex Website Design","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/branding-marketing/website-design/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Logo \u0026amp; Brand Identity","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/branding-marketing/brand-identity/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Forex SEO \u0026amp; Marketing","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/branding-marketing/forex-marketing/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"IB \u0026amp; Affiliate Marketing","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/branding-marketing/ib-marketing/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-link {"label":"Pricing","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/pricing/","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Blog","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/blog/","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"FAQ","url":"<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/faq/","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->

<!-- wp:group {"className":"fgl-header__actions","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group fgl-header__actions"><!-- wp:forexgreylabel/theme-toggle /-->

<!-- wp:buttons {"className":"fgl-header__buttons"} -->
<div class="wp-block-buttons fgl-header__buttons"><!-- wp:button {"className":"is-style-outline fgl-btn-sm"} -->
<div class="wp-block-button is-style-outline fgl-btn-sm"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/contact/">Contact</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"fgl-btn-sm"} -->
<div class="wp-block-button fgl-btn-sm"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( untrailingslashit( home_url() ) ); ?>/get-quote/">Get a Quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
