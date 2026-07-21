# Contributing to Digits Cache Compat

Thanks for helping improve cache compatibility for Digits sites.

Built and maintained by [WebiLoper](https://webiloper.ir) ([@webiloper](https://t.me/webiloper)).

## Development setup

1. Clone into a WordPress `wp-content/plugins/` directory
2. Activate Digits + a supported cache plugin + Digits Cache Compat
3. Use a staging site for cache debugging

## Coding standards

- WordPress PHP coding standards where practical
- Escape late, sanitize early
- No Digits/LiteSpeed file patches
- Keep exclusions conservative: when unsure, prefer no-cache

## Pull requests

Please include:

- Problem reproduced
- Cache plugin used
- How you verified HIT/MISS headers
- Any new filters or settings

## Support

- GitHub Issues: https://github.com/mhghazi82/digits-cache-compat/issues
- Telegram: https://t.me/webiloper
- Website: https://webiloper.ir
