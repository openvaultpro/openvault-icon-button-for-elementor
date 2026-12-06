=== OpenVault Icon Button for Elementor ===
Contributors: openvault
Tags: elementor, button, icon, animation, hover effects
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.8
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Button with icon for the Elementor V4 atomic editor, with modern hover effects and icon animations. Lightweight, no jQuery.

== Description ==

The atomic (V4) Button in Elementor has no icon. Icon Button is that same button
with an icon slot and a set of motion presets, and it keeps everything else native:
colours, typography, padding, radius, borders and hover states are edited in
Elementor's own Style tab, with global classes and variables.

Features:

* Any icon: upload an SVG or pick one from the icon library. Before or after the text, with its own size.
* Button effects: shine sweep, fill slide, glow, lift, flowing border, pulse, spotlight that follows the pointer, magnetic, and click ripple.
* Icon animations on hover: nudge, slide through, reveal, spin, bounce and wiggle.
* Effect colour for every effect: follows the button text by default, or set any hex colour.
* Works as a link or as a button, like the native one.
* Accessible: keyboard focus triggers the same effects as hover, the icon is hidden from screen readers, and every movement stops when the visitor asks for reduced motion.
* Light: a 4 KB stylesheet loaded only on pages that use the widget. The 1 KB script loads only when a button uses a pointer effect (spotlight, magnetic or ripple).

Requires Elementor 4 with the atomic editor (V4) enabled. Look for **Icon Button** in the OpenVault category of the widgets panel, or next to the Button in Atomic elements.

**[Try every effect and icon animation live](https://openvault.pro/plugins/openvault-icon-button-for-elementor?utm_source=wordpress.org&utm_medium=readme&utm_campaign=icon-button#ib-fx)** before you install it.

== Frequently Asked Questions ==

= Where do I change the colours and the spacing between icon and text? =

In the Style tab, like any atomic element. The space between icon and text is the *Gap* setting of the layout.

= Can I use it in Elementor 3 (classic editor)? =

No. It is built on the V4 atomic widget system.

== Screenshots ==

1. Icon Button in the Elementor V4 editor: text, icon, position, size and effects in the Content tab.
2. Some of the button effects and icon animations on hover.
3. Colours, typography, padding and radius are edited in Elementor's own Style tab.

== Changelog ==

= 1.0.8 =
* Constants and script/style handles now use the openvault prefix.

= 1.0.7 =
* Fix: the Elementor editor no longer fails with a critical error on Elementor 4.4.
* Tested with WordPress 7.2.

= 1.0.6 =
* Shine and lift now use the effect colour too.

= 1.0.5 =
* Glow and pulse now fade in smoothly (their colour used to pop in at the end).
* One shared duration and curve for every effect, in and out.

= 1.0.4 =
* Lift effect no longer flickers when the pointer enters at the bottom edge.

= 1.0.3 =
* Also listed under Atomic elements, next to Elementor's Button.

= 1.0.2 =
* The widget now sits in the OpenVault category of the widgets panel, or next to the Button in Atomic elements.

= 1.0.1 =
* Fix: the editor preview failed to load (fatal error when Elementor queried the widget scripts).

= 1.0.0 =
* First release.
