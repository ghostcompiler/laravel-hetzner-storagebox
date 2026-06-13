# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0] - 2026-06-13

### Added
- Initial release of the production-ready Hetzner Storage Box Laravel SDK.
- Complete coverage of all Hetzner Console Storage Box API resources: Storage Boxes, Storage Box Types, Actions, and Locations.
- Retry mechanisms with exponential backoff and `RateLimit-Reset` header handling.
- Concurrency via Guzzle promise mapping for asynchronous calls and batch requests.
- Custom exception mapping for all HTTP error statuses.
- Configuration publish, service provider container binds, and Laravel Facade support.
- Fully compatible with PHP 8.2 through PHP 8.5.
- Supported on Laravel 11 through Laravel 13.
