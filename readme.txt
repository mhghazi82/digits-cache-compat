=== Digits Cache Compat ===
Contributors: webiloper
Donate link: https://webiloper.ir
Tags: digits, litespeed, cache, performance, wp rocket, donotcachepage, persian
Requires at least: 5.8
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Restores page caching when Digits sets DONOTCACHEPAGE site-wide. LiteSpeed / WP Rocket / W3TC compatible. English + Persian UI.

== Description ==

Digits often defines the `DONOTCACHEPAGE` constant on every front-end request. Cache plugins then skip page caching site-wide.

Digits Cache Compat by WebiLoper:

* Stops Digits' blanket defines at the source
* Bridges LiteSpeed Cache, WP Rocket, FlyingPress, W3 Total Cache, Hummingbird, and Cache Enabler
* Keeps Digits login/logout, Digits form pages, and WooCommerce cart/checkout/account uncached
* Ships English + Persian settings UI

Plugin URI: https://github.com/mhghazi82/digits-cache-compat
Author URI: https://webiloper.ir

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/digits-cache-compat`
2. Activate the plugin
3. Go to Settings → Digits Cache Compat
4. Purge your page cache and test a public page as a guest

== Frequently Asked Questions ==

= Does this work without Digits? =

It activates, but it is useful when Digits sets `DONOTCACHEPAGE` too aggressively.

= Will login pages be cached? =

No. Digits login/logout and Digits form pages remain uncached by default.

= Is this affiliated with Digits or LiteSpeed? =

No. Built by WebiLoper.

== Changelog ==

= 1.2.0 =
* Redesigned settings UI with help for every section
* Full Persian + English bilingual support with RTL layout

= 1.1.0 =
* Digits source guard for wp_loaded + logout_url
* Bridges for W3 Total Cache, Hummingbird, Cache Enabler

= 1.0.0 =
* Initial release
