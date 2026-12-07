=== ForexGreyLabel ===
Contributors: forexgreylabel
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme (Full Site Editing) for ForexGreyLabel.io: 58 editable pages built from core blocks, dark and light modes.

== Description ==

Everything on the site is made of standard WordPress blocks, so every page, section, heading, paragraph,
image, button, card, table and FAQ can be edited in the block editor. Nothing is locked inside custom HTML.

* Header and footer are template parts (Appearance > Editor > Patterns > Template parts).
* Templates: pages, blog posts, archives, search, 404, and "Page with title banner" for new pages.
* Dark mode by default with a light mode toggle in the header (remembered per visitor).
* Hero slider, logo marquee, timelines, pricing and package cards, comparison tables, FAQ accordions.
* Section patterns for building new pages (inserter > Patterns > ForexGreyLabel sections).
* Block styles: Card (Group), Tagline (Paragraph), Check marks (List), Round icon and Photo frame (Image), Brand table (Table).
* Enquiry Form block (quote, contact or newsletter) that emails submissions to the address you choose.
* Page titles and meta descriptions for every page (skipped automatically when an SEO plugin is active).

== Installation ==

1. Appearance > Themes > Add New > Upload Theme, choose forexgreylabel.zip, then Activate.
2. You are taken to Appearance > ForexGreyLabel Setup. Click "Create the pages".
   It creates all 58 pages at their original addresses (for example /forex-grey-label/pricing/), sets the
   Home page as the front page and switches permalinks to "Post name" if they were plain.
3. Done. Edit any page in Pages, or the header, footer and templates in Appearance > Editor.

The setup can be run again at any time: existing pages are kept unless you tick "Replace pages".

== Frequently Asked Questions ==

= How do I edit the menu? =
Appearance > Editor > Patterns > Template parts > Header, then select the Navigation block. Menu items,
drop-downs and links are edited in place or in the List View.

= How does the hero slider work in the editor? =
In the editor all slides are shown one under another so each can be edited. On the site they become a
slider with arrows and dots. Add a slide by duplicating one (select the slide group > Duplicate).

= Where do form submissions go? =
To the email set in the form block's settings (sidebar > Form settings), or the site admin email if empty.
Many hosts need an SMTP plugin (for example WP Mail SMTP) for reliable email delivery.

= Where are the SEO title and description? =
Page editor > Options (three dots) > Preferences > Panels > Custom fields: fgl_seo_title and fgl_seo_description.

= Images =
Photos are stored in the theme (assets/images/photos) and linked from the pages, so the setup is fast.
To change an image, select it and click Replace to pick one from the Media Library.

== Changelog ==

= 1.0.0 =
* First release.

== Copyright ==

ForexGreyLabel theme, (C) 2026 ForexGreyLabel.io. Distributed under the terms of the GNU GPL v2 or later.
Photos: Unsplash (https://unsplash.com/license). Fonts: Inter and Jost, SIL Open Font License, loaded from Google Fonts.
