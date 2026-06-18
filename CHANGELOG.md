# Changelog

All notable changes to `licensetorun/laravel-license-client` are documented here.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2026-06-17

Initial release.

### Added
- `License` facade with `activate()`, `validate()`, `isValid()`, `swap()` and
  `checkForUpdate()`.
- `licensed` route middleware to gate routes behind a valid license, with
  configurable `abort_status` / `redirect_route`.
- Artisan commands `license:activate` and `license:status`.
- Cached validation with a configurable TTL (12h by default) so `isValid()` is
  cheap to call on every request.
- Per-tenant usage via `new LicenseClient([...])` for multi-tenant apps.
- Publishable configuration (`php artisan vendor:publish --tag=licensing-config`).
- Laravel package auto-discovery (service provider + `License` alias).
- Every method returns a `LicenseResult` and never throws — network failures
  surface as `error() === 'network_error'`.

[Unreleased]: https://github.com/licensetorun/laravel-license-client/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/licensetorun/laravel-license-client/releases/tag/v1.0.0
