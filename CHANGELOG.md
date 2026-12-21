# Changelog

## [Unreleased] - Wave 2 Lively UI, Blender 2D Outlined Icons & Security Hardening

- Added 10 headless Blender 3.4.1 orthographic 2D outlined in-app icons (`128x128` RGBA PNG, 130.5 KiB total (133,611 bytes)) and `<x-blender-icon>` Blade component.
- Hardened RBAC across Filament `Reports`/`Settings`, `EventAttendeeList`, and Livewire mutations; fixed `EventsSummaryChart` `color_code` column bug; added CSP header and `/calendar/events` 422 JSON validation.
- Upgraded WCAG 2.2 AA contrast tokens (`--ev-accent-btn`), mobile 44px touch targets, guest mobile menu toggle, keyboard modal ARIA, and literal 100.00% L/B/R/F/C coverage including closure regions.

All notable changes to **Eventra** are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2026-12-21

### Added
- **Architectural Hairline-Canvas UI**: Complete frontend and Filament 5 admin panel redesign with synchronized Light (`#F7F6F2`) and Dark (`#0E1012`) themes, Signal Vermilion (`#C2410C`) accent, and self-hosted **JetBrainsMono Nerd Font** (`.woff2` weights 400/500/600/700).
- **Reimagined Blender 2D Outlined Icon & Social Preview**: Headless Blender Cycles rendered 2D outlined Eventra monogram calendar tile (`public/logo.png`, `public/favicon.ico`, `public/apple-touch-icon.png`) and 2x-supersampled `1600x800` social preview (`assets/social_preview.png`).
- **100% Coverage Enforcement**: Added `scripts/run_xdebug_coverage.php` (parallel sharded Xdebug `--path-coverage`) and `scripts/verify_coverage.php` enforcing 100.00% Line, Branch, Region, Function, and Class coverage across `app/`.
- **GitHub Pages Documentation Site**: Added complete static documentation site (`docs/index.html`) with live Playwright screenshots, theme switcher, and scrollspy navigation.
- **Repository Standards**: Added `AGENTS.md`, `SUPPORT.md`, and automated GitHub Pages deployment workflow (`.github/workflows/pages.yml`).
- **Inline SVG Monogram Avatars**: Replaced external `ui-avatars.com` fallback in `User::getAvatarUrl()` with zero-network inline SVG monogram badges.

### Changed
- **Core Stack Upgrade**: Upgraded from Laravel 12 / Filament 4 / Tailwind 3 to **Laravel 13.48.0**, **Filament 5**, **Filament Shield 4.3**, **Livewire 4**, **Pest 4**, **PHPUnit 12.5**, **Larastan 3.16**, **Tailwind CSS 4.3.5**, **Vite 8.4.4**, **FullCalendar 6.1.22**, and **PHP 8.4 / Node 24**.
- **Composer Metadata**: Updated package name to `voxdroid/eventra` and license to `GPL-3.0-or-later`.
- **FullCalendar Skin**: Harmonized FullCalendar controls and active states to `--ev-*` hairline tokens.

### Fixed
- **Database-Agnostic Analytics**: Replaced MySQL-only `DATE_FORMAT()` in `UserActivityChart` with PHP-side grouping so SQLite and PostgreSQL work without errors.
- **SQLite Database Export**: Fixed `Settings::exportDatabase()` to emit `PRAGMA foreign_keys = OFF/ON` on SQLite and strip Laravel 13's `main.` schema prefix via `Schema::getTableListing(schemaQualified: false)`.
- **Guest Notification Bell**: Initialized `$notifications = []` and `$unreadCount = 0` in `NotificationBell` to prevent null iteration errors for unauthenticated visitors.
- **Malformed Wizard Dates**: Guarded `Carbon::parse()` in `event-submission-wizard.blade.php` against partial or invalid date strings.
- **Mobile Navigation Drawer**: Added `[x-cloak]` rule in `resources/css/app.css` so mobile menus stay collapsed prior to Alpine hydration.
- **Event Detail Hero Contrast**: Corrected event detail hero heading contrast over dark banner scrims.
- **Test Determinism**: Froze `Carbon::setTestNow()` in `VenueConflictServiceTest` to eliminate wall-clock race conditions under Xdebug.

### Removed
- Removed legacy unused files (`check_db.php`, `.env.temp`, `.env.dusk.local`, `database/migrations/backup/`), blocking splash screen overlay, `animate.css`, `gsap`, and unused `LoginController::showForgotPasswordForm()`.

## [1.0.0] - 2026-03-30

### Added
- Initial public release of Eventra (EMS) on Laravel 12 and Filament 4 with event submission, venue conflict detection, calendar views, comments, reactions, and Spatie RBAC.
