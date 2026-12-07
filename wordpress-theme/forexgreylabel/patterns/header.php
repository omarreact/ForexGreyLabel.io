<?php
/**
 * Title: Header
 * Slug: forexgreylabel/header
 * Categories: header
 * Inserter: no
 */
?>
<!-- wp:html -->
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-lime focus:px-4 focus:py-2 focus:text-onbrand">Skip to content</a>
    <header data-header class="fixed inset-x-0 top-0 z-40 border-b border-transparent transition">
      <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2.5" aria-label="ForexGreyLabel.io home">
          <svg class="h-9 w-9" viewBox="0 0 40 40" aria-hidden="true"><path d="M6 6h9l19 28h-9z" class="fill-emerald-500 dark:fill-brand"/><path d="M34 6h-9L6 34h9z" class="fill-[#84CC16] dark:fill-lime dark:opacity-90"/></svg>
          <span class="font-heading text-xl font-semibold tracking-tight text-ink-900 dark:text-white">Forex<span class="text-emerald-700 dark:text-brand">Grey</span>Label</span>
        </a>
        <nav class="hidden xl:block" aria-label="Main">
          <ul class="flex items-center gap-7">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand">Home</a></li>
            <li class="group relative">
              <button type="button" class="flex items-center gap-1 text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand" aria-haspopup="true">
                About
                <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </button>
              <div class="invisible absolute left-0 top-full z-50 w-60 pt-5 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                <ul class="rounded-xl border border-ink-900/10 dark:border-white/10 bg-mist-800 dark:bg-ink-800 py-3 shadow-2xl">
                  <li>
                    <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="block rounded px-4 py-2 text-sm text-ink-900/75 dark:text-white/75 hover:bg-ink-900/5 dark:hover:bg-white/5 hover:text-emerald-700 dark:hover:text-brand">About Us</a>
                  </li>
                  <li>
                    <a href="<?php echo esc_url( home_url( '/about-us/why-choose-us/' ) ); ?>" class="block rounded px-4 py-2 text-sm text-ink-900/75 dark:text-white/75 hover:bg-ink-900/5 dark:hover:bg-white/5 hover:text-emerald-700 dark:hover:text-brand">Why Choose Us</a>
                  </li>
                  <li>
                    <a href="<?php echo esc_url( home_url( '/about-us/testimonials/' ) ); ?>" class="block rounded px-4 py-2 text-sm text-ink-900/75 dark:text-white/75 hover:bg-ink-900/5 dark:hover:bg-white/5 hover:text-emerald-700 dark:hover:text-brand">Client Testimonials</a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="group relative">
              <button type="button" class="flex items-center gap-1 text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand" aria-haspopup="true">
                Solutions
                <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </button>
              <div class="invisible absolute left-1/2 top-full z-50 w-[min(92vw,1040px)] -translate-x-1/2 pt-5 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                <div class="grid gap-8 rounded-2xl border border-ink-900/10 dark:border-white/10 bg-mist-800 dark:bg-ink-800 p-8 shadow-2xl" style="grid-template-columns:repeat(4,minmax(0,1fr))">
                  <div>
                    <a href="<?php echo esc_url( home_url( '/forex-white-label/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Forex White Label</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-white-label/mt4-white-label/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT4 White Label</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-white-label/mt5-white-label/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT5 White Label</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-white-label/pricing/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">White Label Pricing</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-white-label/vs-grey-label/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">White Label vs Grey Label</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/forex-grey-label/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Forex Grey Label</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-grey-label/mt4-grey-label/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT4 Grey Label</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-grey-label/mt5-grey-label/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT5 Grey Label</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-grey-label/pricing/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Grey Label Pricing</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-grey-label/upgrade-to-admin/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Upgrade Grey Label to Admin License</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/mt-admin-license/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">MT4 / MT5 Admin License</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/mt-admin-license/mt4-admin/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT4 Admin License</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/mt-admin-license/mt5-admin/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT5 Admin License</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/forex-broker-turnkey/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Forex Broker Turnkey</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-broker-turnkey/packages/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Turnkey Packages</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-broker-turnkey/how-it-works/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Launch in 2 Days (Process)</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </li>
            <li class="group relative">
              <button type="button" class="flex items-center gap-1 text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand" aria-haspopup="true">
                Technology
                <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </button>
              <div class="invisible absolute left-1/2 top-full z-50 w-[min(92vw,1040px)] -translate-x-1/2 pt-5 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                <div class="grid gap-8 rounded-2xl border border-ink-900/10 dark:border-white/10 bg-mist-800 dark:bg-ink-800 p-8 shadow-2xl" style="grid-template-columns:repeat(4,minmax(0,1fr))">
                  <div>
                    <a href="<?php echo esc_url( home_url( '/forex-liquidity/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Forex Liquidity</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-liquidity/a-book-b-book/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">A-Book / B-Book / Hybrid</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-liquidity/liquidity-bridge/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Liquidity Bridge</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-liquidity/prime-of-prime/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Prime of Prime (PoP)</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/forex-crm/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Fx CRM | TradeRoom</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-crm/traders-room/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Trader&#x27;s Room (Client Portal)</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-crm/ib-portal/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">IB / Affiliate Portal</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-crm/back-office/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Back Office &amp; Admin Panel</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-crm/kyc/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">KYC &amp; Compliance Module</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-crm/payments-automation/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Deposit / Withdrawal Automation</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/trading-platforms/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Trading Platforms</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/trading-platforms/web-trader/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Web Trader</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/trading-platforms/mobile-app/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Mobile Trading App (iOS / Android)</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/trading-platforms/desktop/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Desktop Platform</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/tools-for-brokers/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Tools for Brokers</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/tools-for-brokers/mt-plugins/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">MT4 / MT5 Plugins</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/tools-for-brokers/risk-management/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Risk Management Tools</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/tools-for-brokers/payment-gateways/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Payment Gateways (PSPs)</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/tools-for-brokers/reports/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Reports &amp; Analytics</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/tools-for-brokers/copy-trading/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Copy Trading / PAMM / MAM</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </li>
            <li class="group relative">
              <button type="button" class="flex items-center gap-1 text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand" aria-haspopup="true">
                Services
                <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </button>
              <div class="invisible absolute left-1/2 top-full z-50 w-[min(92vw,520px)] -translate-x-1/2 pt-5 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                <div class="grid gap-8 rounded-2xl border border-ink-900/10 dark:border-white/10 bg-mist-800 dark:bg-ink-800 p-8 shadow-2xl" style="grid-template-columns:repeat(2,minmax(0,1fr))">
                  <div>
                    <a href="<?php echo esc_url( home_url( '/forex-company-license/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Fx Company &amp; License</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-company-license/company-formation/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Offshore Company Formation</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-company-license/license-options/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Forex License Options</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/forex-company-license/bank-merchant-account/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Bank &amp; Merchant Account Support</a>
                      </li>
                    </ul>
                  </div>
                  <div>
                    <a href="<?php echo esc_url( home_url( '/branding-marketing/' ) ); ?>" class="mb-3 block font-heading font-semibold text-ink-900 dark:text-white hover:text-emerald-700 dark:hover:text-brand">Branding &amp; Marketing</a>
                    <ul class="space-y-1">
                      <li>
                        <a href="<?php echo esc_url( home_url( '/branding-marketing/website-design/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Forex Website Design</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/branding-marketing/brand-identity/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Logo &amp; Brand Identity</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/branding-marketing/forex-marketing/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">Forex SEO &amp; Marketing</a>
                      </li>
                      <li>
                        <a href="<?php echo esc_url( home_url( '/branding-marketing/ib-marketing/' ) ); ?>" class="block py-1 text-sm text-ink-900/65 dark:text-white/65 hover:text-emerald-700 dark:hover:text-brand">IB &amp; Affiliate Marketing</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </li>
            <li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand">Pricing</a></li>
            <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand">Blog</a></li>
            <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="text-sm font-medium text-ink-900/85 dark:text-white/85 hover:text-emerald-700 dark:hover:text-brand">FAQ</a></li>
          </ul>
        </nav>
        <div class="flex items-center gap-3">
          <button type="button" data-theme-toggle aria-label="Switch to light theme" title="Switch theme" class="flex h-10 w-10 items-center justify-center rounded-full border border-ink-900/15 dark:border-white/15 text-ink-900 dark:text-white transition hover:border-brand hover:text-emerald-700 dark:hover:text-brand">
            <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
          </button>
          <div class="hidden items-center gap-3 xl:flex">
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="inline-flex items-center gap-1.5 rounded-md border border-brand/50 px-4 py-2 text-sm font-medium text-ink-900 dark:text-white hover:bg-brand hover:text-onbrand">
              Contact
              <svg class="h-3.5 w-3.5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
            </a>
            <a href="<?php echo esc_url( home_url( '/get-quote/' ) ); ?>" class="inline-flex items-center gap-1.5 rounded-md bg-lime px-4 py-2 text-sm font-semibold text-onbrand hover:bg-brand">
              Get a Quote
              <svg class="h-3.5 w-3.5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
            </a>
          </div>
          <button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" class="rounded-md border border-ink-900/15 dark:border-white/15 p-2 text-ink-900 dark:text-white xl:hidden">
          <span class="sr-only">Open menu</span>
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
        </div>
      </div>
      <div id="mobile-menu" class="hidden max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-ink-900/10 dark:border-white/10 bg-mist-800 dark:bg-ink-800 px-4 pb-6 sm:px-6 xl:hidden">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block py-3 text-ink-900 dark:text-white">Home</a>
        <div class="border-t border-ink-900/5 dark:border-white/5">
          <button type="button" data-submenu-toggle aria-expanded="false" class="flex w-full items-center justify-between py-3 text-left text-ink-900 dark:text-white">
            About
            <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="hidden pb-3 pl-2">
            <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">About Us</a>
            <a href="<?php echo esc_url( home_url( '/about-us/why-choose-us/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Why Choose Us</a>
            <a href="<?php echo esc_url( home_url( '/about-us/testimonials/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Client Testimonials</a>
          </div>
        </div>
        <div class="border-t border-ink-900/5 dark:border-white/5">
          <button type="button" data-submenu-toggle aria-expanded="false" class="flex w-full items-center justify-between py-3 text-left text-ink-900 dark:text-white">
            Solutions
            <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="hidden pb-3 pl-2">
            <a href="<?php echo esc_url( home_url( '/forex-white-label/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Forex White Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-white-label/mt4-white-label/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT4 White Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-white-label/mt5-white-label/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT5 White Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-white-label/pricing/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">White Label Pricing</a>
            <a href="<?php echo esc_url( home_url( '/forex-white-label/vs-grey-label/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">White Label vs Grey Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-grey-label/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Forex Grey Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-grey-label/mt4-grey-label/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT4 Grey Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-grey-label/mt5-grey-label/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT5 Grey Label</a>
            <a href="<?php echo esc_url( home_url( '/forex-grey-label/pricing/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Grey Label Pricing</a>
            <a href="<?php echo esc_url( home_url( '/forex-grey-label/upgrade-to-admin/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Upgrade Grey Label to Admin License</a>
            <a href="<?php echo esc_url( home_url( '/mt-admin-license/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">MT4 / MT5 Admin License</a>
            <a href="<?php echo esc_url( home_url( '/mt-admin-license/mt4-admin/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT4 Admin License</a>
            <a href="<?php echo esc_url( home_url( '/mt-admin-license/mt5-admin/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT5 Admin License</a>
            <a href="<?php echo esc_url( home_url( '/forex-broker-turnkey/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Forex Broker Turnkey</a>
            <a href="<?php echo esc_url( home_url( '/forex-broker-turnkey/packages/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Turnkey Packages</a>
            <a href="<?php echo esc_url( home_url( '/forex-broker-turnkey/how-it-works/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Launch in 2 Days (Process)</a>
          </div>
        </div>
        <div class="border-t border-ink-900/5 dark:border-white/5">
          <button type="button" data-submenu-toggle aria-expanded="false" class="flex w-full items-center justify-between py-3 text-left text-ink-900 dark:text-white">
            Technology
            <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="hidden pb-3 pl-2">
            <a href="<?php echo esc_url( home_url( '/forex-liquidity/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Forex Liquidity</a>
            <a href="<?php echo esc_url( home_url( '/forex-liquidity/a-book-b-book/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">A-Book / B-Book / Hybrid</a>
            <a href="<?php echo esc_url( home_url( '/forex-liquidity/liquidity-bridge/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Liquidity Bridge</a>
            <a href="<?php echo esc_url( home_url( '/forex-liquidity/prime-of-prime/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Prime of Prime (PoP)</a>
            <a href="<?php echo esc_url( home_url( '/forex-crm/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Fx CRM | TradeRoom</a>
            <a href="<?php echo esc_url( home_url( '/forex-crm/traders-room/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Trader&#x27;s Room (Client Portal)</a>
            <a href="<?php echo esc_url( home_url( '/forex-crm/ib-portal/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">IB / Affiliate Portal</a>
            <a href="<?php echo esc_url( home_url( '/forex-crm/back-office/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Back Office &amp; Admin Panel</a>
            <a href="<?php echo esc_url( home_url( '/forex-crm/kyc/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">KYC &amp; Compliance Module</a>
            <a href="<?php echo esc_url( home_url( '/forex-crm/payments-automation/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Deposit / Withdrawal Automation</a>
            <a href="<?php echo esc_url( home_url( '/trading-platforms/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Trading Platforms</a>
            <a href="<?php echo esc_url( home_url( '/trading-platforms/web-trader/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Web Trader</a>
            <a href="<?php echo esc_url( home_url( '/trading-platforms/mobile-app/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Mobile Trading App (iOS / Android)</a>
            <a href="<?php echo esc_url( home_url( '/trading-platforms/desktop/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Desktop Platform</a>
            <a href="<?php echo esc_url( home_url( '/tools-for-brokers/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Tools for Brokers</a>
            <a href="<?php echo esc_url( home_url( '/tools-for-brokers/mt-plugins/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">MT4 / MT5 Plugins</a>
            <a href="<?php echo esc_url( home_url( '/tools-for-brokers/risk-management/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Risk Management Tools</a>
            <a href="<?php echo esc_url( home_url( '/tools-for-brokers/payment-gateways/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Payment Gateways (PSPs)</a>
            <a href="<?php echo esc_url( home_url( '/tools-for-brokers/reports/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Reports &amp; Analytics</a>
            <a href="<?php echo esc_url( home_url( '/tools-for-brokers/copy-trading/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Copy Trading / PAMM / MAM</a>
          </div>
        </div>
        <div class="border-t border-ink-900/5 dark:border-white/5">
          <button type="button" data-submenu-toggle aria-expanded="false" class="flex w-full items-center justify-between py-3 text-left text-ink-900 dark:text-white">
            Services
            <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="hidden pb-3 pl-2">
            <a href="<?php echo esc_url( home_url( '/forex-company-license/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Fx Company &amp; License</a>
            <a href="<?php echo esc_url( home_url( '/forex-company-license/company-formation/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Offshore Company Formation</a>
            <a href="<?php echo esc_url( home_url( '/forex-company-license/license-options/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Forex License Options</a>
            <a href="<?php echo esc_url( home_url( '/forex-company-license/bank-merchant-account/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Bank &amp; Merchant Account Support</a>
            <a href="<?php echo esc_url( home_url( '/branding-marketing/' ) ); ?>" class="block py-2 font-medium text-ink-900/90 dark:text-white/90">Branding &amp; Marketing</a>
            <a href="<?php echo esc_url( home_url( '/branding-marketing/website-design/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Forex Website Design</a>
            <a href="<?php echo esc_url( home_url( '/branding-marketing/brand-identity/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Logo &amp; Brand Identity</a>
            <a href="<?php echo esc_url( home_url( '/branding-marketing/forex-marketing/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">Forex SEO &amp; Marketing</a>
            <a href="<?php echo esc_url( home_url( '/branding-marketing/ib-marketing/' ) ); ?>" class="block py-1.5 pl-4 text-sm text-ink-900/60 dark:text-white/60">IB &amp; Affiliate Marketing</a>
          </div>
        </div>
        <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="block border-t border-ink-900/5 dark:border-white/5 py-3 text-ink-900 dark:text-white">Pricing</a>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="block border-t border-ink-900/5 dark:border-white/5 py-3 text-ink-900 dark:text-white">Blogs &amp; News</a>
        <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="block border-t border-ink-900/5 dark:border-white/5 py-3 text-ink-900 dark:text-white">FAQ</a>
        <div class="flex gap-3 border-t border-ink-900/5 dark:border-white/5 pt-5">
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="group inline-flex items-center gap-2 rounded-md px-6 py-3 text-sm font-semibold transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_12px_30px_-12px_rgba(20,255,153,.7)] border border-brand/60 text-ink-900 dark:text-white hover:bg-brand hover:text-onbrand flex-1 justify-center">
            Contact
            <svg class="h-3.5 w-3.5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
          </a>
          <a href="<?php echo esc_url( home_url( '/get-quote/' ) ); ?>" class="group inline-flex items-center gap-2 rounded-md px-6 py-3 text-sm font-semibold transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_12px_30px_-12px_rgba(20,255,153,.7)] bg-lime text-onbrand hover:bg-brand flex-1 justify-center">
            Get a Quote
            <svg class="h-3.5 w-3.5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
          </a>
        </div>
      </div>
    </header>
<!-- /wp:html -->
