=== Cinza Slider ===
Contributors: razorfrog
Tags: slider, slideshow, carousel, metafizzy, flickity
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.6.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A minimal slider plugin built with Flickity.

== Description ==
Cinza Slider is a minimal slider plugin built with <a href="https://flickity.metafizzy.co/" target="_blank">Flickity</a> by Metafizzy. It makes lightweight and flexible sliders that can be easily customized with CSS.

Visit our website to view the <a href="https://razorfrog.com/cinza-slider/" target="_blank">plugin demo</a>.

Sliders are built to meet WCAG 2.2: each slider and slide is named for screen readers, keyboard focus is always visible, the dots are real buttons, and autoplaying sliders show a Play/Pause button, stop when a keyboard user tabs in, and stay still for visitors whose system is set to reduce motion. The Play/Pause button appears when autoplay is on and there are at least two slides. It can be hidden under Options > Navigation, but that isn't recommended.

== Installation ==
Upload the Cinza Slider plugin to your WordPress site, activate it, and start creating sliders.

== Screenshots ==
1. Global slider settings
2. Slide cell fields
3. Play/Pause button in the bottom-right corner

== Changelog ==

Newest first. Dates are YYYY-MM-DD.

= 2.6.0 (unreleased) =
Improved
* The dots are easier to tap: each one responds in an area up to 24 by 24 pixels around it. They look the same, and neighboring dots never overlap.
* For visitors whose system is set to reduce motion, slides now change at once instead of sliding or fading. Autoplay already stayed still for them.

Fixed
* Slide images are no longer downloaded twice on slow connections. An image still loading when the slider started was also fetched at full size, next to the smaller copy the browser had picked.
* Tab reaches the links in the slide that shows, also after autoplay has changed slides. Before, it could skip them until a click or a key press.
* On sliders with the watchCSS option, links can be reached with Tab while the slider is switched off.

= 2.5.1 (2026-12-22) =
Fixed
* On themes that style every button with !important, the dots could take on the theme's button color (since 2.5.0). They now keep their own look on any theme.

= 2.5.0 (2026-12-22) =
Fixed
* The dots now work with a keyboard and a screen reader on every slider. Each dot is a real button with a name ("Go to slide 2 of 4"), the current one is marked, and it shows a focus ring. Before, the dots were plain list items that only a mouse or a finger could use. They look the same and are the same size, and CSS written for .dot still applies.
* With rfAccessibility on and no arrows, Tab goes to each dot instead of stopping on the list of dots, where no key did anything.

= 2.4.1 (2026-12-18) =
Added
* A cslider_slide_content filter to change a slide's text before it prints (for example, to run a site's own shortcodes in it).

Fixed
* With the lazyLoad option on, slides shown beside the selected one (sliders with several cells in view) load right away too, instead of showing as empty images until the slider moves.
* Later slides load at low priority (fetchpriority="low") instead of lazily. With lazy loading, sites that serve WebP images through <picture> (ShortPixel and similar plugins) made browsers download each later slide twice, once as JPG and once as WebP.
* No more layout shift on full-width sliders while the page loads: the slider's own CSS now comes before the slider, and only its height and opacity animate. Before, a full-width slider could be drawn at the column's width for a moment and then slide out across the screen.

= 2.4.0 (2026-12-18) =
Improved
* Slide images from the Media Library come with srcset and sizes where the plugin can tell how wide they are drawn (object-fit contain, fill or scale-down, or cover with the slider's own height settings), so small screens download a smaller copy. Sliders whose height is set in the theme or in custom CSS keep the full-size image: with cover, a phone crops such an image from the sides and draws it much wider than the screen, and a smaller copy would look blurry. The new cslider_use_srcset and cslider_image_sizes filters let a site turn srcset on and describe the drawn width.
* The first slide's image loads first and right away (fetchpriority="high"), since it is usually the largest thing on the page (Largest Contentful Paint). Later slides wait until the page has loaded, then load before their turn comes.
* With the lazyLoad option on, the first slide now loads with the page instead of waiting for the slider to start.
* Slide images carry their width and height, so browsers can hold their space before they load.

= 2.3.2 (2026-12-18) =
Fixed
* Sliders show their first slide right away instead of fading in after the page loads, so the slide's image counts as loaded much sooner (Largest Contentful Paint, a Core Web Vitals measure). Sliders with the watchCSS option still fade in.
* Tested with WordPress 7.2.

= 2.3.1 (2026-12-18) =
Fixed
* The page no longer jumps while a slider loads (what 2.3.0 set out to do): the slider no longer starts at zero height, so its first slide holds the space from the start. Sliders with the watchCSS option keep their old behavior.
* The slider's stylesheet and scripts now carry the plugin version in their address, so browsers and caches load the new files after an update instead of keeping old copies.

= 2.3.0 (2026-12-17) =
Fixed
* Pages no longer jump while a slider loads. Until the slider starts, only its first slide shows, instead of every slide stacked one under another (Google measured this as a large layout shift on phones). Sliders with the watchCSS option keep their old behavior.

= 2.2.0 (2026-11-18) =
Added
* A Razorfrog box on the edit screen with links to get help and leave a review, and a list of our other free plugins. It replaces the Developers box.

= 2.1.0 (2026-11-04) =
Accessibility release (WCAG 2.2). Existing autoplaying sliders now show the Play/Pause button.

Added
* Each slider is a named region ("Slideshow, carousel"; the cinza_slider_label filter changes the name), and each slide is labeled "1 of 5" and so on.
* Slide links now have a name: the slide's text, or else its image's alt text, plus "(opens in a new tab)" when they open one.
* Visible keyboard focus rings on the slider, its arrows, dots and slide links. They show only after a key press, never after a mouse click or tap, and Flickity's blue ring on clicked arrows is gone.
* Autoplay stops when a keyboard user tabs into the slider, and doesn't start for visitors whose system is set to reduce motion. The Play/Pause button can still start it.

Changed
* The Play/Pause button now shows on every autoplaying slider. The old "Play/Pause button" checkbox is replaced by "Hide the Play/Pause button", which is off by default and not recommended.
* The rfAccessibility option no longer hides focus outlines or adds the pink focus highlight. It still controls which slider controls take keyboard focus.

= 2.0.0 (2026-10-30) =
Razorfrog is now the developer of Cinza Slider. Settings, layout and behavior work as before.

Changed
* The plugin author and links now point to Razorfrog (razorfrog.com).
* The plugin demo is now at razorfrog.com/cinza-slider.

Removed
* The Cinza button in the editor's Developers box.

= 1.4.0 (2026-10-30) =
Security release. Slider settings, layout and behavior work as before.

Changed
* Tested with WordPress 7.1.

Security
* Slide IDs, slide links and image alt text are now escaped in the slider output.

= 1.3.4 (2026-10-07) =
Existing slider settings, autoplay looping and click/tap behavior are unchanged.

Added
* Optional, keyboard-accessible Play/Pause button in the bottom-right corner. It is off by default and needs autoplay and at least two slides.
* Sliders paused with the button stay paused when the browser tab becomes visible again.
* The button is not duplicated when a slider is removed and set up again.

Changed
* Tested with WordPress 7.1.3.

Security
* The included PHP files can't be opened directly.

= 1.3.3 (2026-07-24) =
Fixed
* Autoplay no longer stops for good after a tap on mobile when Pause autoplay on hover is off.

= 1.3.2 (2026-07-09) =
Changed
* Tested with WordPress 7.0.

Fixed
* Autoplay no longer stops for good after a click when Pause autoplay on hover is off.

= 1.3.1 (2025-12-09) =
Changed
* Tested with WordPress 6.9.

Security
* Security fixes.

= 1.3.0 (2024-10-22) =
Changed
* Tested with WordPress 6.6.2.

= 1.2.9 (2024-02-20) =
Fixed
* Minor CSS accessibility fix.

= 1.2.8 (2024-02-14) =
Changed
* Sliders no longer have their own single page on the front end.
* Tested with WordPress 6.4.3.

= 1.2.7 (2023-12-21) =
Changed
* Tested with WordPress 6.4.2.

Fixed
* Tab order with the rfAccessibility setting.

= 1.2.6 (2023-12-12) =
Added
* Alt text on slide images.

= 1.2.5 (2023-08-01) =
Fixed
* The lazyLoad setting.

= 1.2.4 (2023-07-26) =
Added
* lazyLoad setting.

= 1.2.3 (2023-06-16) =
Changed
* Minor interface improvements.

= 1.2.2 (2023-05-19) =
Fixed
* Conflict between the image size and the `<picture>` tag.

= 1.2.1 (2023-04-18) =
Added
* mfAccessibility and rfAccessibility settings for front-end accessibility.
* Better support for the `<picture>` tag.

Changed
* Updated how setGallerySize and adaptiveHeight work together.
* Checkboxes in the editor are now toggles.
* Updated the editor style, with accessibility improvements.
* Tested with WordPress 6.2.

= 1.2.0 (2023-01-27) =
Changed
* Updated the website and demo links.
* Tested with WordPress 6.1.1.

= 1.1.4 (2022-12-09) =
Added
* Browser compatibility setting for gradient overlays.

Changed
* Sliders no longer have single pages.
* The editor works better on smaller screens.
* Tested with WordPress 6.1.

= 1.1.3 (2022-11-07) =
Changed
* Tested with WordPress 6.1.

= 1.1.2 (2022-10-20) =
Added
* Developers box in the editor.

Changed
* Updated the editor style.
* Updated the plugin's WordPress.org images.

Fixed
* PHP 8.0 compatibility fixes.

= 1.1.1 (2022-09-15) =
Added
* With Rank Math, sliders are set to noindex, nofollow.

Changed
* The Rank Math filters only run when Rank Math is active.
* Improved meta field validation.

= 1.1.0 (2022-08-17) =
Fixed
* PHP 8 warnings.

= 1.0.9 (2022-08-04) =
Fixed
* The static layer.

= 1.0.8 (2022-08-03) =
Added
* Hash navigation setting, using Flickity hash 1.0.4 (modified from 1.0.3).

Changed
* Updated Flickity from 2.2.2 to 2.3.0.

Fixed
* Slide IDs.

= 1.0.7 (2022-06-17) =
Added
* A unique ID for each slide.

Changed
* Updated the shortcode validation.
* Tested with PHP 8.

= 1.0.6 (2022-06-16) =
Fixed
* A front-end script error with the draggable setting.
* The editor style.

= 1.0.5 (2022-06-01) =
Changed
* Tested with WordPress 6.0.

= 1.0.4 (2022-05-25) =
Fixed
* Custom post type and shortcode fixes.

= 1.0.3 (2022-05-25) =
Changed
* Interface improvements.

= 1.0.2 (2021-12-22) =
Fixed
* Minor bug fixes.

= 1.0.1 (2021-12-22) =
Fixed
* Minor bug fixes.

= 1.0.0 (2021-12-15) =
First release.

== Upgrade Notice ==

= 2.6.0 =
Slide images no longer download twice on slow connections, dots are easier to tap, and Tab always reaches the visible slide's links.

= 2.5.1 =
Fixes slider dots showing in the theme's button color on some themes.

= 2.5.0 =
Accessibility fix. The slider dots now work with a keyboard and a screen reader. They look the same.

= 2.4.1 =
Faster pages: slide images are sized for each screen, the first slide loads first, and full-width sliders no longer shift while the page loads.

= 2.1.0 =
Accessibility release. Autoplaying sliders now show a Play/Pause button, slides and links are named for screen readers, and focus rings are always visible.

= 2.0.0 =
Razorfrog is now the developer of Cinza Slider. No changes to settings or behavior.

= 1.4.0 =
Security release. No changes to slider settings or behavior.

= 1.3.4 =
Adds an optional Play/Pause button, disabled by default. Enable it per slider under Options > Navigation. Tested with WordPress 7.1.3.
