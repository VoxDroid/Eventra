# AGENTS.md — Eventra Engineering & Agent Guide

This file defines repository conventions, architecture invariants, and verification gates for automated coding agents and human contributors working on **Eventra**.

## Stack & Runtime Invariants

- **PHP**: 8.4+ (`composer.json` targets Laravel 13, Filament 5, Filament Shield 4, Livewire 4, Pest 4, PHPUnit 12.5, Larastan 3, Pint 1).
- **Frontend**: Node.js 24+, Tailwind CSS 4 (`@tailwindcss/vite`), Vite 8, FullCalendar 6, Alpine.js.
- **Typography & Theme**: Self-hosted `JetBrainsMono Nerd Font` (`.woff2` in `public/fonts/jetbrains-mono/` and `docs/assets/fonts/`). Semantic light/dark CSS tokens (`--ev-*`) defined in `resources/css/app.css`. No external Google Fonts or CDN hotlinks.
- **Design System**: Architectural Hairline-Canvas (sharp 1px hairlines, restrained palette `#F7F6F2` / `#0E1012` / `#C2410C` / `#1D4ED8`, zero decorative glassmorphism, zero animated gradients, zero emojis in UI/docs/code).

## Repository Map

- `app/Services/` — Domain services (`EventService`, `VenueConflictService`, `CommentService`, `DatabaseProvisioner`).
- `app/Models/` — Eloquent models with explicit `@return HasMany<..., $this>` PHPDocs for PHPStan Level 5.
- `app/Livewire/` — Reactive frontend components (`EventSearch`, `EventSubmissionWizard`, `EventRegistration`, `EventAttendeeList`, `EventComments`, `EventReactions`, `NotificationBell`).
- `app/Filament/` — Filament 5 resources, 7 widgets (database-agnostic queries for SQLite/MySQL/PostgreSQL), `Reports`, and `Settings`.
- `app/Policies/` & `app/Http/Middleware/` — Ownership, Spatie RBAC, banned/restricted status enforcement.
- `scripts/run_xdebug_coverage.php` & `scripts/verify_coverage.php` — Sharded Xdebug path-coverage runner and strict 100.00% L/B/R/F/C verifier.
- `docs/` — GitHub Pages static site (`docs/index.html`) + Markdown architecture/installation/deployment docs + live Playwright screenshots.

## Mandatory Verification Gates Before Committing

Every change to `app/`, `resources/`, `routes/`, `config/`, or `database/` MUST pass all gates:

1. **Tests & 100.00% Coverage**:
   ```bash
   php scripts/run_xdebug_coverage.php "$(which php-xdebug)" /tmp/eventra_coverage.cov 2
   php scripts/verify_coverage.php /tmp/eventra_coverage.cov
   ```
   - All `app/` files must maintain **100.00% Lines, Branches, Regions, Functions, and Classes**.
   - Note: In namespaced PHP 8.4 files, qualify internal PHP functions (e.g. `\in_array`, `\substr`, `\preg_match`) where needed so OPcache does not emit dead namespace-fallback branches.
   - Keep maintenance-mode tests (`Artisan::call('down')`) isolated from parallel shards (listed in `scripts/run_xdebug_coverage.php`).
2. **Static Analysis & Formatting**:
   ```bash
   ./vendor/bin/phpstan analyze --memory-limit=1G
   ./vendor/bin/pint --test
   ```
3. **Frontend Build & Lint**:
   ```bash
   npm run lint
   npm run build
   ```
4. **Documentation Parity**: Any route, command, role, model, or configuration change must be mirrored in `README.md`, `docs/index.html`, and the relevant `docs/*.md` guide.
5. **Git Workflow**: Work on feature branches, sign all commits with GPG (`git commit -S`), open a PR, and merge only after all CI checks are green.

## In-App Blender 2D Outlined Icon Suite & Exports

- 10 headless Blender 3.4.1 Cycles PNG icons live in `public/images/icons/` (mirrored to `docs/assets/icons/`) and render via `<x-blender-icon name="..." />`.
- `IcsExportService` powers `/events/{event:slug}/calendar.ics` and `/calendar/feed.ics`; `Reports` and `EventController::exportAttendees` enforce Shield permissions and CSV formula neutralization.
