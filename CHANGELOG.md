# Changelog

All notable changes to `codersandip/telescope-exporter` will be documented in this file.

## v2.0.0 - 2026-09-29

- Added `ignored_headers` configuration to filter out unwanted headers from exports.
- Removed `/export` prefix from routes for a cleaner URL structure.
- Added official support for Laravel 12 and Laravel 13.
- Added support for Laravel Telescope versions 6 and 7.

## v1.0.0 - 2026-04-30

- Initial release.
- Export Laravel Telescope request entries as formatted cURL commands.
- Export Laravel Telescope request entries as Postman Collection v2.1 JSON.
- Added browser export UI.
- Added full Telescope request URL input with UUID extraction.
- Added async export generation without full page reload.
- Added copy buttons for cURL and Postman output.
- Added download buttons for cURL and Postman Collection files.
- Added dark/light mode toggle.
- Added Laravel 8, 9, 10, and 11 support.
- Added Telescope authorization middleware integration.
