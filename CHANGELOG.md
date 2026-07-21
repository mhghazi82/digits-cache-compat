# Changelog

All notable changes to Digits Cache Compat are documented in this file.

## [1.2.0] - 2026-07-22

### Added

- Redesigned settings UI with sectioned panels, toggle switches, and help callouts
- Full Persian (fa / fa_IR) translations with English as the default language
- RTL-aware admin layout for Persian WordPress sites
- Step-by-step guidance for every settings group
- Public GitHub release packaging for WebiLoper (`mhghazi82/digits-cache-compat`)

## [1.1.0] - 2026-07-22

### Added

- **Digits source guard** — stops Digits from defining `DONOTCACHEPAGE` on every `wp_loaded` request (`digits_login`) and on every `logout_url` render
- Full bridges for **W3 Total Cache**, **Hummingbird**, and **Cache Enabler**
- Detection + status UI for WP Super Cache, WP Fastest Cache, SiteGround Speed Optimizer, and Breeze (helped by source guard)
- AJAX / REST request protection in exclusion logic
- Settings upgrade migration for new options

### Fixed

- Removed overly broad `[dm-page]` shortcode exclusion (menu login buttons were treated as form pages)
- Narrowed sensitive query detection to Digits auth params only
- Debug logging no longer floods on pre-`template_redirect` evaluations
- Stronger sanitization for custom exclude paths

### Security / safety

- Login, logout, Digits form pages, and WooCommerce cart/checkout/account remain uncached by default

## [1.0.0] - 2026-07-22

### Added

- Initial public release
- LiteSpeed Cache, WP Rocket, and FlyingPress bridges
- Safe exclusions, settings UI, admin-bar debug, developer filters
