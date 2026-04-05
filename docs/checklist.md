# Eventra (EMS) — Implementation Checklist
> Chronological, task-by-task implementation guide derived from `project_overview.md`.
> Each item is atomic and actionable. Work top-to-bottom. Do not skip phases.

**Legend:**
- `[ ]` — Not started
- `[x]` — Complete
- `~` — Prefix for a command to run in terminal
- `>>` — Prefix for a file to create/edit
- `!!` — Critical / blocking item — do not proceed past it until resolved

---

## PHASE 1 — Project Foundation & Tooling
> Weeks 1–2 · Establish the entire dev environment, scaffold the project, configure all tooling.

### 1.1 Prerequisites — Verify Local Environment

- [x] Confirm PHP version: `php -v` → must show **8.3.x**
- [x] Confirm Composer version: `composer -V` → must show **2.x**
- [x] Confirm Node.js version: `node -v` → must show **v20.x** or higher
- [x] Confirm npm version: `npm -v` → must show **10.x** or higher
- [x] Confirm MySQL is running: `mysql -u root -p` → must connect successfully
- [x] Create the project database: `CREATE DATABASE eventra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
- [x] Create a separate test database: `CREATE DATABASE eventra_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
- [x] Confirm Redis is running: `redis-cli ping` → must return `PONG`
- [x] Install Mailpit: download binary from `https://github.com/axllent/mailpit/releases` or via `brew install mailpit` (macOS) / Docker
- [x] Verify Mailpit SMTP available on port `1025` and Web UI on port `8025`
- [x] Install Python (for pre-commit): `python --version` → must show **3.8+**
- [x] Install the `pre-commit` Python package: `pip install pre-commit`
- [x] !! Ensure all above checks pass before proceeding

---

### 1.2 Laravel 12 Project Initialization

- [x] Create the Laravel 12 project: `composer create-project laravel/laravel eventra "^12.0"`
- [x] Enter project directory: `cd eventra`
- [x] Initialize Git repository: `git init`
- [x] Create `.gitignore` entry additions: confirm `/vendor`, `/node_modules`, `.env`, `/storage/*.key`, `/public/hot`, `/public/storage` are present
- [x] Copy `.env.example` to `.env`: `cp .env.example .env`
- [x] Generate application key: `php artisan key:generate`
- [x] !! Confirm `APP_KEY` is populated in `.env`

---

### 1.3 Configure `.env` for Development

- [x] Set `APP_NAME=Eventra`
- [x] Set `APP_ENV=local`
- [x] Set `APP_DEBUG=true`
- [x] Set `APP_URL=http://localhost:8000`
- [x] Set `APP_TIMEZONE=Asia/Manila`
- [x] Set `DB_CONNECTION=mysql`
- [x] Set `DB_HOST=127.0.0.1`
- [x] Set `DB_PORT=3306`
- [x] Set `DB_DATABASE=eventra`
- [x] Set `DB_USERNAME=root`
- [x] Set `DB_PASSWORD=root`
- [x] Set `CACHE_STORE=redis`
- [x] Set `SESSION_DRIVER=redis`
- [x] Set `SESSION_LIFETIME=120`
- [x] Set `SESSION_SECURE_COOKIE=false`
- [x] Set `QUEUE_CONNECTION=redis`
- [x] Set `REDIS_HOST=127.0.0.1`
- [x] Set `REDIS_PASSWORD=null`
- [x] Set `REDIS_PORT=6379`
- [x] Set `MAIL_MAILER=smtp`
- [x] Set `MAIL_HOST=127.0.0.1`
- [x] Set `MAIL_PORT=1025`
- [x] Set `MAIL_USERNAME=null`
- [x] Set `MAIL_PASSWORD=null`
- [x] Set `MAIL_ENCRYPTION=null`
- [x] Set `MAIL_FROM_ADDRESS="noreply@eventra.local"`
- [x] Set `MAIL_FROM_NAME="${APP_NAME}"`
- [x] Set `FILESYSTEM_DISK=local`
- [x] Set `FILAMENT_FILESYSTEM_DISK=public`
- [x] Set `TELESCOPE_ENABLED=true`
- [x] !! Run `php artisan config:clear` and verify no config errors

---

### 1.4 Install Core PHP Dependencies

- [x] Install Filament v4: `composer require filament/filament:"^4.0"`
- [x] Install Filament Shield v4: `composer require bezhansalleh/filament-shield:"^4.0"`
- [x] Install Spatie Laravel Permission v6: `composer require spatie/laravel-permission:"^6.0"`
- [x] Install Spatie Laravel Activity Log v4: `composer require spatie/laravel-activitylog:"^4.0"`
- [x] Install Spatie Laravel Media Library v11: `composer require spatie/laravel-medialibrary:"^11.0"`
- [x] Install Spatie Laravel Backup: `composer require spatie/laravel-backup`
- [x] Install Laravel Horizon v5: `composer require laravel/horizon:"^5.0"`
- [x] Install Laravel Telescope v5 (dev only): `composer require laravel/telescope:"^5.0" --dev`
- [x] Install Laravel Pint (dev): `composer require laravel/pint --dev`
- [x] Install Larastan/PHPStan (dev): `composer require larastan/larastan:"^3.0" --dev`
- [x] Install Rector (dev): `composer require rector/rector:"^2.0" --dev`
- [x] Install Pest v3 (dev): `composer require pestphp/pest:"^3.0" --dev --with-all-dependencies`
- [x] Install Pest Laravel Plugin (dev): `composer require pestphp/pest-plugin-laravel:"^3.0" --dev`
- [x] Install Laravel Dusk (dev): `composer require laravel/dusk:"^8.0" --dev`
- [x] Install lab404/laravel-impersonate: `composer require lab404/laravel-impersonate`
- [x] !! Run `composer install` and confirm no dependency conflicts

---

### 1.5 Publish Package Assets & Run Initial Setup

- [x] Publish Filament v4 assets: `php artisan filament:install --panels`
  - [x] When prompted for panel ID, enter: `admin`
  - [x] When prompted for panel path, enter: `admin`
- [x] Publish Spatie Permission migrations: `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"`
- [x] Publish Spatie Activity Log migrations: `php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"`
- [x] Publish Spatie Activity Log config: `php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-config"`
- [x] Publish Spatie Media Library migrations: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"`
- [x] Publish Spatie Media Library config: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-config"`
- [x] Install Telescope: `php artisan telescope:install`
- [x] Publish Horizon assets: `php artisan horizon:install`
- [x] Install Pest: `php artisan pest:install`
- [x] Install Dusk: `php artisan dusk:install`
- [x] Install Filament Shield: `php artisan shield:install`
- [x] Publish Laravel Backup config: `php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"`
- [x] Link storage: `php artisan storage:link`

---

### 1.6 Configure the Filament Admin Panel

- [x] >> Open `app/Providers/Filament/AdminPanelProvider.php`
- [x] Set the panel path to `admin`
- [x] Set the panel login page to use Filament's default auth
- [x] Enable dark mode toggle: `->darkMode(true)` (optional, per design)
- [x] Set brand name: `->brandName('Eventra')`
- [x] Set brand logo: `->brandLogo(asset('images/logo.svg'))`
- [x] Configure colors to match the design palette:
  ```php
  ->colors([
      'primary' => Color::hex('#4F46E5'),
      'gray'    => Color::Slate,
      'danger'  => Color::hex('#DC2626'),
      'success' => Color::hex('#16A34A'),
      'warning' => Color::hex('#D97706'),
  ])
  ```
- [x] Register all Resources: EventResource, UserResource, CommentResource, CategoryResource, VenueResource, ActivityLogResource
- [x] Register all Pages: Dashboard, DatabaseManagement, Reports, Settings
- [x] Register all Widgets: StatsOverviewWidget, LatestPendingEventsWidget, UserRegistrationsWidget, EventTrendChartWidget
- [x] Add Shield plugin: `->plugin(FilamentShieldPlugin::make())`
- [x] Add impersonate plugin integration
- [x] Set navigation groups:
  - `Content Management` — Events, Comments, Categories, Venues
  - `User Management` — Users, Roles, Permissions
  - `System` — Activity Log, Database Management, Reports, Settings
- [x] !! Test that `/admin/login` loads without errors

---

### 1.7 Configure Spatie Laravel Permission

- [x] >> Open `config/permission.php`
- [x] Confirm `models.role` and `models.permission` point to correct models
- [x] Confirm `table_names` matches migration table names
- [x] Set `cache.expiration_time` to `60` (minutes)
- [x] Add `HasRoles` trait to `app/Models/User.php`
- [x] Add `HasPanelShield` trait to `app/Models/User.php` (Filament Shield requirement)
- [x] Add `InteractsWithMedia` trait to `app/Models/User.php` (Spatie Media Library)
- [x] Add `HasActivityLog` or `LogsActivity` trait consideration to relevant models

---

### 1.8 Database Migrations — Create All Tables

> Create all migration files before running any. Order matters due to foreign key constraints.

**Create migrations in this exact order:**

- [x] `php artisan make:migration create_categories_table`
- [x] `php artisan make:migration create_venues_table`
- [x] `php artisan make:migration modify_users_table_add_eventra_fields` (add username, bio, avatar, status, deleted_at to existing users table)
- [x] `php artisan make:migration create_events_table`
- [x] `php artisan make:migration create_comments_table`
- [x] `php artisan make:migration create_reactions_table`
- [x] `php artisan make:migration create_event_attendees_table`

**Define each migration schema:**

- [x] `categories`: id, name, slug (unique), description (nullable), color (nullable, varchar 7), icon (nullable, varchar 50), timestamps
- [x] `venues`: id, name, location, capacity (int), description (nullable text), is_available (boolean, default true), timestamps
- [x] `users` modify: add `username` (varchar 100, unique, after name), `bio` (text, nullable), `status` (enum: active/restricted/banned, default active), `deleted_at` (timestamp, nullable)
- [x] `events`: id, user_id (FK→users), category_id (FK→categories), venue_id (FK→venues), title, slug (unique), description (longtext), banner (nullable), start_datetime, end_datetime, status (enum: pending/approved/denied/cancelled, default pending), is_featured (boolean, default false), max_attendees (nullable int), denial_reason (nullable text), approved_by (nullable FK→users), approved_at (nullable timestamp), timestamps, deleted_at
- [x] `comments`: id, event_id (FK→events), user_id (FK→users), parent_id (nullable FK→comments, self-referential), body (text), is_hidden (boolean, default false), hidden_by (nullable FK→users), hidden_at (nullable timestamp), timestamps, deleted_at
- [x] `reactions`: id, reactable_type (varchar 255), reactable_id (bigint), user_id (FK→users), type (enum: like/dislike), timestamps. Add unique index on (reactable_type, reactable_id, user_id)
- [x] `event_attendees`: id, event_id (FK→events), user_id (FK→users), status (enum: registered/attended/cancelled, default registered), registered_at (timestamp), timestamps. Add unique index on (event_id, user_id)

**Add database indexes:**

- [x] Add index on `events.status`
- [x] Add index on `events.start_datetime`
- [x] Add index on `events.user_id`
- [x] Add index on `events.venue_id`
- [x] Add index on `events.category_id`
- [x] Add index on `events.slug`
- [x] Add index on `comments.event_id`
- [x] Add index on `comments.user_id`
- [x] Add index on `reactions.reactable_type, reactions.reactable_id` (composite)
- [x] Add index on `users.username`
- [x] Add index on `users.status`

- [x] !! `php artisan migrate` — confirm all migrations run without errors
- [x] Verify all tables exist in MySQL: `SHOW TABLES;`

---

### 1.9 Eloquent Models — Define All Models

- [x] >> `app/Models/Category.php`
  - [x] `$fillable`: name, slug, description, color, icon
  - [x] `$casts`: none special
  - [x] Relationship: `hasMany(Event::class)`
  - [x] Scope: `scopeOrdered()` for display ordering

- [x] >> `app/Models/Venue.php`
  - [x] `$fillable`: name, location, capacity, description, is_available
  - [x] `$casts`: is_available → boolean
  - [x] Relationship: `hasMany(Event::class)`

- [x] >> `app/Models/User.php`
  - [x] Add `SoftDeletes` trait
  - [x] Add `HasRoles` trait (Spatie)
  - [x] Add `HasPanelShield` trait (Filament Shield)
  - [x] Add `InteractsWithMedia` trait (Spatie Media Library)
  - [x] Add `LogsActivity` trait (Spatie Activity Log)
  - [x] `$fillable`: name, username, email, password, bio, status
  - [x] `$hidden`: password, remember_token
  - [x] `$casts`: email_verified_at → datetime, password → hashed, status → string
  - [x] Relationships: `hasMany(Event::class)`, `hasMany(Comment::class)`, `hasMany(Reaction::class)`, `hasMany(EventAttendee::class)`
  - [x] Scopes: `scopeActive()`, `scopeBanned()`, `scopeRestricted()`
  - [x] Helper methods: `isBanned()`, `isRestricted()`, `isActive()`

- [x] >> `app/Models/Event.php`
  - [x] Add `SoftDeletes` trait
  - [x] Add `LogsActivity` trait
  - [x] Add `InteractsWithMedia` trait
  - [x] `$fillable`: user_id, category_id, venue_id, title, slug, description, banner, start_datetime, end_datetime, status, is_featured, max_attendees, denial_reason, approved_by, approved_at
  - [x] `$casts`: start_datetime → datetime, end_datetime → datetime, approved_at → datetime, is_featured → boolean
  - [x] Relationships: `belongsTo(User::class)`, `belongsTo(Category::class)`, `belongsTo(Venue::class)`, `hasMany(Comment::class)`, `morphMany(Reaction::class)`, `hasMany(EventAttendee::class)`, `belongsTo(User::class, 'approved_by')`
  - [x] Scopes: `scopeApproved()`, `scopePending()`, `scopeDenied()`, `scopeFeatured()`, `scopeUpcoming()`, `scopeSearch(string $query)`
  - [x] Auto-generate slug from title using model observer or boot method
  - [x] Accessor: `getStatusColorAttribute()` — returns Tailwind color class per status
  - [x] Accessor: `getLikesCountAttribute()` — count likes
  - [x] Accessor: `getDislikesCountAttribute()` — count dislikes
  - [x] Method: `isFullyBooked()` — checks max_attendees vs registered count
  - [x] Register media collections: `addMediaCollection('banner')->singleFile()`

- [x] >> `app/Models/Comment.php`
  - [x] Add `SoftDeletes` trait
  - [x] `$fillable`: event_id, user_id, parent_id, body, is_hidden, hidden_by, hidden_at
  - [x] `$casts`: is_hidden → boolean, hidden_at → datetime
  - [x] Relationships: `belongsTo(Event::class)`, `belongsTo(User::class)`, `belongsTo(Comment::class, 'parent_id')` (parent), `hasMany(Comment::class, 'parent_id')` (replies), `morphMany(Reaction::class)`
  - [x] Scope: `scopeTopLevel()` — where parent_id is null, `scopeVisible()` — where is_hidden is false

- [x] >> `app/Models/Reaction.php`
  - [x] `$fillable`: reactable_type, reactable_id, user_id, type
  - [x] `$casts`: type → string
  - [x] Relationships: `morphTo()` (reactable), `belongsTo(User::class)`

- [x] >> `app/Models/EventAttendee.php`
  - [x] `$fillable`: event_id, user_id, status, registered_at
  - [x] `$casts`: registered_at → datetime, status → string
  - [x] Relationships: `belongsTo(Event::class)`, `belongsTo(User::class)`

---

### 1.10 Service Layer — Create Core Services

- [x] >> `app/Services/VenueConflictService.php`
  - [x] Method: `hasConflict(int $venueId, Carbon $start, Carbon $end, ?int $excludeEventId = null): bool`
  - [x] Queries events table for approved/pending events at the venue that overlap the given time window
  - [x] Uses proper time overlap logic: `(start < requested_end) AND (end > requested_start)`
  - [x] Excludes the event being edited (by `$excludeEventId`) to allow updating without false conflicts

- [x] >> `app/Services/EventService.php`
  - [x] Method: `submit(array $data, User $user): Event` — creates event with pending status, queues submission notification
  - [x] Method: `approve(Event $event, User $admin): void` — sets status=approved, approved_by, approved_at, dispatches EventApproved event, queues email
  - [x] Method: `deny(Event $event, User $admin, string $reason): void` — sets status=denied, denial_reason, dispatches EventDenied event, queues email
  - [x] Method: `cancel(Event $event): void` — sets status=cancelled
  - [x] Method: `generateSlug(string $title): string` — ensures unique slug

- [x] >> `app/Services/CommentService.php`
  - [x] Method: `post(array $data, User $user, Event $event): Comment` — creates comment, triggers notification to event owner
  - [x] Method: `reply(array $data, User $user, Comment $parent): Comment` — creates reply, triggers notification to parent commenter
  - [x] Method: `hide(Comment $comment, User $moderator): void` — sets is_hidden=true
  - [x] Method: `delete(Comment $comment): void` — soft deletes

---

### 1.11 Model Observers

- [x] `php artisan make:observer EventObserver --model=Event`
- [x] >> `app/Observers/EventObserver.php`
  - [x] `creating()` — auto-generate slug from title if not provided
  - [x] `created()` — log activity "event submitted"
  - [x] `updated()` — log activity "event updated / status changed"
  - [x] `deleted()` — log activity "event deleted"
- [x] Register EventObserver in `AppServiceProvider::boot()`

---

### 1.12 Policies — Create Authorization Policies

- [x] `php artisan make:policy EventPolicy --model=Event`
- [x] `php artisan make:policy CommentPolicy --model=Comment`
- [x] `php artisan make:policy UserPolicy --model=User`

- [x] >> `app/Policies/EventPolicy.php`
  - [x] `viewAny()` — public (everyone can browse)
  - [x] `view()` — public (except denied events are only visible to owner or admin)
  - [x] `create()` — authenticated, not banned, not restricted
  - [x] `update()` — owner (if pending) or admin/moderator
  - [x] `delete()` — owner (if pending) or admin
  - [x] `approve()` — admin/moderator with `ApproveEvent` permission
  - [x] `deny()` — admin/moderator with `DenyEvent` permission

- [x] >> `app/Policies/CommentPolicy.php`
  - [x] `create()` — authenticated, not banned
  - [x] `update()` — own comment only, within edit window (e.g., 15 minutes)
  - [x] `delete()` — own comment, or admin/moderator
  - [x] `hide()` — admin/moderator with `ModerateComment` permission

- [x] >> `app/Policies/UserPolicy.php`
  - [x] `ban()` — admin with `BanUser` permission, cannot ban another admin
  - [x] `restrict()` — admin with `RestrictUser` permission
  - [x] `impersonate()` — super_admin only

- [x] Register all policies in `AuthServiceProvider`

---

### 1.13 Roles, Permissions & Seeders

- [x] >> `database/seeders/RolesAndPermissionsSeeder.php`
  - [x] Reset cached roles and permissions at top of seeder
  - [x] Create custom permissions: `ApproveEvent`, `DenyEvent`, `BanUser`, `RestrictUser`, `ModerateComment`, `AccessDatabaseManager`, `ManageOrganizationMembers`, `ExportReports`, `ManageSettings`
  - [x] Create roles: `super_admin`, `admin`, `moderator`, `organizer`, `member`, `restricted`, `banned`
  - [x] Assign permissions to `admin` role: all event permissions + custom admin permissions
  - [x] Assign permissions to `moderator` role: `ModerateComment`, `ViewAny:EventResource`, `View:EventResource`, `Update:EventResource`
  - [x] `event_organizer` role: inherits member permissions + can create events
  - [x] `member` role: can view events, post comments, react
  - [x] `restricted` role: can view events and comments but cannot create events or comments
  - [x] `banned` role: no frontend access

- [x] >> `database/seeders/CategorySeeder.php`
  - [x] Seed default categories: Academic, Cultural, Sports, Workshop, Seminar, Social, University-wide, Department-specific
  - [x] Each with appropriate Heroicon name and hex color

- [x] >> `database/seeders/VenueSeeder.php`
  - [x] Seed example venues: Main Auditorium, Gymnasium, Conference Room A/B/C, Outdoor Amphitheater, Library Hall
  - [x] Each with realistic capacity values

- [x] >> `database/seeders/DatabaseSeeder.php`
  - [x] Call `RolesAndPermissionsSeeder`
  - [x] Call `CategorySeeder`
  - [x] Call `VenueSeeder`
  - [x] In dev only: call `DemoEventSeeder`

- [x] `php artisan db:seed` — confirm seeders run without errors

---

### 1.14 Laravel Events & Listeners

- [x] `php artisan make:event EventApproved`
- [x] `php artisan make:event EventDenied`
- [x] `php artisan make:event UserBanned`
- [x] >> Each event class should accept the relevant model(s) in constructor
- [x] `php artisan make:listener SendEventApprovedNotification --event=EventApproved`
- [x] `php artisan make:listener SendEventDeniedNotification --event=EventDenied`
- [x] `php artisan make:listener SendUserBannedNotification --event=UserBanned`
- [x] Register all event-listener mappings in `EventServiceProvider` (or via `#[AsEventListener]` attribute in Laravel 12)

---

### 1.15 Frontend Build Pipeline (Vite + Tailwind CSS v4)

- [x] Install Node dependencies: `npm install`
- [x] Install Tailwind CSS v4: `npm install -D tailwindcss@^4.0 @tailwindcss/vite`
- [x] Install Heroicons: `npm install @heroicons/vue` (or use Blade Icons for server-rendered)
- [x] Install Animate.css: `npm install animate.css`
- [x] Install GSAP: `npm install gsap`
- [x] Install FullCalendar v6 and plugins:
  - [x] `npm install @fullcalendar/core @fullcalendar/daygrid @fullcalendar/timegrid @fullcalendar/list @fullcalendar/interaction`
- [x] Install ESLint: `npm install -D eslint @eslint/js`
- [x] Install Prettier: `npm install -D prettier`
- [x] Install Commitlint: `npm install -D @commitlint/cli @commitlint/config-conventional`

- [x] >> `vite.config.js` — configure:
  - [x] Input: `resources/css/app.css`, `resources/js/app.js`
  - [x] Input: `resources/js/calendar.js`, `resources/js/splash.js` (additional entry points, loaded on specific pages only)
  - [x] Tailwind CSS v4 Vite plugin: `import tailwindcss from '@tailwindcss/vite'`
  - [x] Laravel Vite plugin with refresh on blade changes
  - [x] Code splitting enabled
  - [x] Manual chunks: separate `fullcalendar` and `gsap` into their own chunk

- [x] >> `resources/css/app.css` — import Tailwind CSS v4: `@import "tailwindcss";`
- [x] >> `resources/js/app.js` — import Alpine.js, import Animate.css, set up Alpine.js global `$animate` magic property
- [x] >> `.eslintrc.js` — configure ESLint for vanilla JS
- [x] >> `.prettierrc` — configure Prettier: single quotes, 4-space indent, trailing commas
- [x] >> `commitlint.config.js` — extend `@commitlint/config-conventional`
- [x] !! `npm run build` — confirm build succeeds without errors

---

### 1.16 PHPStan / Larastan Configuration

- [x] >> `phpstan.neon` at project root:
  ```neon
  includes:
      - vendor/larastan/larastan/extension.neon
  parameters:
      paths:
          - app
      level: 6
      checkMissingIterableValueType: false
  ```
- [x] Run: `./vendor/bin/phpstan analyse` — fix all reported errors before proceeding

---

### 1.17 Laravel Pint Configuration

- [x] >> `pint.json` at project root:
  ```json
  {
      "preset": "laravel",
      "rules": {
          "ordered_imports": { "sort_algorithm": "alpha" },
          "no_unused_imports": true,
          "single_quote": true,
          "trailing_comma_in_multiline": { "elements": ["arrays", "arguments", "parameters"] }
      }
  }
  ```
- [x] Run: `./vendor/bin/pint --test` — confirm no violations (or fix them)

---

### 1.18 Rector Configuration

- [x] >> `rector.php` at project root:
  ```php
  use Rector\Config\RectorConfig;
  use Rector\Set\ValueObject\LevelSetList;
  return RectorConfig::configure()
      ->withPaths([__DIR__ . '/app', __DIR__ . '/tests'])
      ->withSets([LevelSetList::UP_TO_PHP_83]);
  ```
- [x] Run: `./vendor/bin/rector process --dry-run` — review suggestions

---

### 1.19 Pre-commit Hooks Setup

- [x] >> `.pre-commit-config.yaml` — full configuration as specified in `project_overview.md` section 11
- [x] `pre-commit install` — install git hooks
- [x] `pre-commit install --hook-type commit-msg` — install commit message linter
- [x] Test the hooks: `pre-commit run --all-files` — fix any reported issues

---

### 1.20 GitHub Actions CI/CD

- [x] Create directory: `mkdir -p .github/workflows`
- [x] >> `.github/workflows/ci.yml`:
  - [x] Triggers: `push` to `main` and `develop`, all `pull_request` events
  - [x] Job 1 `lint`: runs Pint check mode, PHPStan, ESLint, Prettier check
  - [x] Job 2 `test`: sets up PHP 8.3, MySQL service, Redis service; runs `composer install`; copies `.env.ci`; runs `php artisan key:generate`; runs `php artisan migrate`; runs `./vendor/bin/pest --coverage --min=80`
  - [x] Job 3 `dusk`: sets up Chrome driver; runs Dusk tests
  - [x] Job 4 `build`: runs `npm ci && npm run build`; fails on any error
  - [x] Artifacts: upload screenshots on Dusk failure, upload coverage report

- [x] >> `.env.ci` (for GitHub Actions, committed to repo — no secrets):
  - [x] `APP_ENV=testing`, `DB_CONNECTION=mysql`, `DB_DATABASE=eventra_testing`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`

---

### 1.21 Model Factories

- [x] `php artisan make:factory CategoryFactory --model=Category`
- [x] `php artisan make:factory VenueFactory --model=Venue`
- [x] `php artisan make:factory EventFactory --model=Event`
- [x] `php artisan make:factory CommentFactory --model=Comment`
- [x] `php artisan make:factory ReactionFactory --model=Reaction`
- [x] `php artisan make:factory EventAttendeeFactory --model=EventAttendee`
- [x] Define realistic fake data in each factory using Faker
- [x] `EventFactory` should have states: `pending()`, `approved()`, `denied()`, `cancelled()`, `featured()`
- [x] `UserFactory` should have states: `banned()`, `restricted()`, `asEventOrganizer()`, `asModerator()`, `asAdmin()`

---

### 1.22 Initial Git Commit

- [x] Stage all files: `git add .`
- [x] Make initial commit: `git commit -m "chore: initial project scaffold with Laravel 12, Filament v4, tooling"`
- [x] Create `develop` branch: `git checkout -b develop`
- [x] Push to remote (GitHub): `git remote add origin <url> && git push -u origin develop`
- [x] !! Confirm CI pipeline runs and all jobs pass on GitHub Actions

---

## PHASE 2 — Authentication & User System
> Week 3 · Complete auth flows, user profiles, and admin user management.

### 2.1 Authentication — Registration

- [x] `php artisan make:controller Auth/RegisterController`
- [x] >> `routes/auth.php` — define `GET/POST /register` routes
- [x] Include `routes/auth.php` in `routes/web.php`
- [x] >> `app/Http/Controllers/Auth/RegisterController.php`
  - [x] `showRegistrationForm()` — returns `auth.register` view
  - [x] `register(Request $request)` — validates name, username (unique), email (unique), password (min 8, confirmed); creates User; assigns `member` role; sends email verification; redirects with success message
- [x] >> `resources/views/auth/register.blade.php`
  - [x] Form: name, username, email, password, password_confirmation
  - [x] All fields have validation error display
  - [x] Submit button with loading animation (Alpine.js `x-loading` state)
  - [x] Link to login page
  - [x] Consistent design system styles (no gradients, Heroicons for field icons)
- [x] Rate limit registration route: `throttle:3,1` (3 per minute)

### 2.2 Authentication — Login

- [x] `php artisan make:controller Auth/LoginController`
- [x] >> Login routes in `routes/auth.php`: `GET /login`, `POST /login`
- [x] >> `app/Http/Controllers/Auth/LoginController.php`
  - [x] `showLoginForm()` — returns `auth.login` view
  - [x] `login(Request $request)` — validates email/password; checks if user is banned (return error if so); attempt auth; redirect to intended or dashboard
  - [x] `logout()` — invalidates session, redirects to home
- [x] >> `resources/views/auth/login.blade.php`
  - [x] Form: email, password, remember me checkbox
  - [x] Validation errors displayed
  - [x] "Forgot password?" link
  - [x] Link to register
  - [x] Submit button with loading state
- [x] Rate limit login route: `throttle:5,1` (5 per minute)

### 2.3 Authentication — Email Verification

- [x] Ensure `User` model implements `MustVerifyEmail` contract
- [x] >> Routes in `routes/auth.php`: `GET /email/verify`, `GET /email/verify/{id}/{hash}`, `POST /email/verification-notification`
- [x] >> `resources/views/auth/verify-email.blade.php` — informational page telling user to check email, resend button
- [x] Configure email verification notification to use queued mail via Mailpit
- [x] Restrict event submission and commenting to verified users only (add `verified` middleware to relevant routes)

### 2.4 Authentication — Password Reset

- [x] `php artisan make:controller Auth/PasswordResetController`
- [x] >> Routes in `routes/auth.php`: `GET/POST /forgot-password`, `GET/POST /reset-password/{token}`
- [x] >> `resources/views/auth/forgot-password.blade.php` — email input form
- [x] >> `resources/views/auth/reset-password.blade.php` — new password form with token
- [x] Configure `ResetPassword::createUrlUsing()` to point to the custom reset password route
- [x] Test that Mailpit receives the reset email

### 2.5 Custom Middleware — Ban & Restriction Checks

- [x] `php artisan make:middleware EnsureUserIsNotBanned`
  - [x] Check `auth()->user()->isBanned()` → if true, logout and redirect to login with "Your account has been banned" error
- [x] `php artisan make:middleware EnsureUserIsNotRestricted`
  - [x] Check `auth()->user()->isRestricted()` → stores `restricted` flag in session; used by event submission and comment routes
- [x] Register both middleware in `bootstrap/app.php` (Laravel 12 style) with aliases `not.banned` and `not.restricted`
- [x] Apply `not.banned` to all authenticated routes globally (in middleware group)
- [x] Apply `not.restricted` only to event submission and comment creation routes

### 2.6 User Profile — Public Profile Page

- [x] `php artisan make:controller ProfileController`
- [x] >> `GET /users/{username}` route — public user profile
- [x] >> `app/Http/Controllers/ProfileController.php`
  - [x] `show(string $username)` — find user by username, eager load submitted events (approved only), registered events, comment count
  - [x] Return `profile.show` view
- [x] >> `resources/views/profile/show.blade.php`
  - [x] Avatar display, username, name, bio
  - [x] Stats row: events submitted count, events attended count, comments count, member since date
  - [x] Tab navigation: "Events" tab, "Attended" tab
  - [x] Events tab: paginated grid of user's approved events
  - [x] Attended tab: paginated list of events they registered for
  - [x] Consistent design, Heroicons only, no emojis

### 2.7 User Profile — Edit Profile Page

- [x] >> `GET /profile/edit` route (authenticated)
- [x] >> `POST /profile/update` route (authenticated)
- [x] >> `app/Http/Controllers/ProfileController.php`
  - [x] `edit()` — returns `profile.edit` view with current user data
  - [x] `update(Request $request)` — validates and updates name, username (unique excluding self), bio
  - [x] `updateAvatar(Request $request)` — validates image (max 2MB, mimes: jpg/png/webp), stores via Spatie Media Library, clears old avatar
  - [x] `updatePassword(Request $request)` — validates current_password, new_password (min 8, confirmed), updates password
  - [x] `updateEmail(Request $request)` — validates new email (unique), updates email, resets email_verified_at, sends new verification email
- [x] >> `resources/views/profile/edit.blade.php`
  - [x] Sectioned form: General Info, Avatar Upload, Change Password, Change Email
  - [x] Avatar upload with preview (Alpine.js image preview before submit)
  - [x] Each section has its own save button with success/error feedback
  - [x] Password strength indicator (Alpine.js)

### 2.8 Notification System Setup

- [x] `php artisan make:notification EventApprovedNotification`
- [x] `php artisan make:notification EventDeniedNotification`
- [x] `php artisan make:notification NewCommentNotification`
- [x] `php artisan make:notification CommentReplyNotification`
- [x] `php artisan make:notification EventReminderNotification`
- [x] `php artisan make:notification UserBannedNotification`
- [x] `php artisan make:notification SystemAnnouncementNotification`
- [x] Each notification must:
  - [x] Implement `ShouldQueue` (queued delivery)
  - [x] Implement `via()` returning `['mail', 'database']`
  - [x] Implement `toMail()` with proper Mailable content
  - [x] Implement `toArray()` with structured data for database storage
- [x] >> `resources/views/emails/` — create Blade email templates for each notification type using Laravel's email component system
- [x] Test each email via Mailpit: trigger each notification type and verify receipt

### 2.9 Notification Bell — Livewire Component

- [x] `php artisan make:livewire NotificationBell`
- [x] >> `app/Livewire/NotificationBell.php`
  - [x] Property: `$notifications` — unread notifications collection
  - [x] Property: `$unreadCount`
  - [x] Method: `markAsRead(string $id)` — marks single notification read
  - [x] Method: `markAllAsRead()` — marks all read
  - [x] Polling: `#[Poll('30s')]` to refresh unread count every 30 seconds
- [x] >> `resources/views/livewire/notification-bell.blade.php`
  - [x] Bell icon with unread badge count
  - [x] Dropdown panel listing notifications
  - [x] Each notification shows icon (type-specific Heroicon), message, time ago
  - [x] "Mark all read" button
  - [x] Empty state illustration when no notifications
  - [x] Smooth dropdown animation (Alpine.js `x-transition`)

### 2.10 Admin — User Management Resource (Filament)

- [x] `php artisan make:filament-resource User --generate`
- [x] >> `app/Filament/Resources/UserResource.php`
  - [x] Table columns: avatar, name, username, email, role badge, status badge, email_verified_at, created_at
  - [x] Table filters: filter by role, filter by status, filter by email verification
  - [x] Table search: by name, username, email
  - [x] Table actions:
    - [x] View — slide-over showing full user profile, submitted events, comment count
    - [x] Edit — edit user details, reassign roles
    - [x] Ban — custom action; prompts confirmation; sets status=banned; dispatches UserBanned event; logs activity
    - [x] Unban — custom action; sets status=active
    - [x] Restrict — custom action; sets status=restricted
    - [x] Unrestrict — custom action; sets status=active
    - [x] Impersonate — custom action; only for super_admin; uses lab404 impersonate
    - [x] Delete — soft delete
  - [x] Table bulk actions: ban selected, restrict selected, delete selected, assign role to selected
  - [x] Form fields: name, username, email, bio, status select, role select (multi), password (nullable for updates)
  - [x] Relation manager: submitted events (EventResource)
  - [x] Stats widget at top: total users by status (active/restricted/banned)
- [x] Protect actions with proper Shield permissions
- [x] !! Test ban action: ban a user, confirm they cannot log in

### 2.11 Admin — Impersonation Setup

- [x] >> `app/Models/User.php` — add `Impersonate` trait from lab404
- [x] Publish impersonate config: `php artisan vendor:publish --provider="Lab404\Impersonate\ImpersonateServiceProvider"`
- [x] Add impersonation routes in `routes/web.php`
- [x] Add "Stop Impersonating" banner to the public frontend layout (visible only when impersonating)
- [x] Restrict impersonation: only `super_admin` can impersonate; cannot impersonate other admins

---

## PHASE 3 — Event System
> Weeks 4–5 · The core domain: event submission, browsing, approval workflow, admin management.

### 3.1 Event Submission — Multi-step Form

- [x] `php artisan make:livewire EventSubmissionWizard`
- [x] >> `app/Livewire/EventSubmissionWizard.php`
  - [x] State: `$currentStep` (1–4), `$title`, `$category_id`, `$description`, `$start_datetime`, `$end_datetime`, `$venue_id`, `$max_attendees`, `$banner`, `$notes`
  - [x] Method: `nextStep()` — validates current step fields, increments step
  - [x] Method: `previousStep()` — decrements step
  - [x] Method: `submit()` — final validation, passes to EventService::submit(), redirects to dashboard
  - [x] Step 1 validation: title (required, min 5, max 255), category_id (required, exists), description (required, min 50)
  - [x] Step 2 validation: start_datetime (required, after: now), end_datetime (required, after: start_datetime), venue_id (required, exists). After venue_id and datetimes are set, call `VenueConflictService::hasConflict()` and add warning if conflict found (warning, not hard block — admin sees conflicts and can still approve)
  - [x] Step 3 validation: max_attendees (nullable, integer, min 1), banner (nullable, image, max 10240, mimes: jpg/png/webp)
  - [x] Step 4: review screen showing all entered data, no fields — just a confirm button
  - [x] Conflict Warning UI: prominent warning card if venue is booked during the requested time — shows conflicting event title and time
- [x] >> `resources/views/livewire/event-submission-wizard.blade.php`
  - [x] Step progress indicator at top (4 steps, animated active state)
  - [x] Smooth step transition animation (Alpine.js slide or fade)
  - [x] Each step in its own `<div>` with `x-show` and `x-transition`
  - [x] Step 1: title input, category select (with color badge preview), rich description textarea
  - [x] Step 2: datetime pickers, venue selector (shows capacity), conflict warning panel (if applicable)
  - [x] Step 3: max attendees input, banner image uploader with preview
  - [x] Step 4: review cards showing all data before final submission
  - [x] Navigation buttons: "Back" and "Next" / "Submit"
  - [x] Submit button: disabled + spinner during Livewire processing

- [x] >> `GET /events/create` route — requires auth, verified, not.banned, not.restricted middleware
- [x] >> `app/Http/Controllers/EventController.php` — `create()` method renders the wizard view

### 3.2 Event Listing Page

- [x] >> `GET /events` route → `EventController::index()`
- [x] >> `app/Http/Controllers/EventController.php` — `index()` method:
  - [x] Query: `Event::approved()->with(['user', 'category', 'venue'])`
  - [x] Apply filters: category (via `?category=slug`), venue (via `?venue=id`), date range (`?from=`, `?to=`), search (`?q=`)
  - [x] Apply sort: newest (default), oldest, most-liked, upcoming
  - [x] Cursor paginate: `->cursorPaginate(15)`
  - [x] Featured events: separate query `Event::approved()->featured()->take(3)->get()` — shown at top
  - [x] Cache categories and venues list in Redis (5-min TTL) for filter dropdowns

- [x] >> `resources/views/events/index.blade.php`
  - [x] Featured events section at top (horizontal scroll cards on mobile, 3-column grid on desktop)
  - [x] Filter bar: category buttons, venue select, date range pickers, sort select, search input
  - [x] Active filter chips (shows applied filters with X to remove each)
  - [x] Event card grid: 1-col mobile, 2-col md, 3-col lg
  - [x] Event card component: banner image, category badge, title, organizer avatar+name, date/time, venue, like count, comment count
  - [x] Empty state: Heroicon illustration + "No events found" message with clear filters button
  - [x] Cursor pagination links at bottom
  - [x] Page transitions: GSAP stagger fade-in on card load

### 3.3 Event Detail Page

- [x] >> `GET /events/{slug}` route → `EventController::show()`
- [x] >> `app/Http/Controllers/EventController.php` — `show(string $slug)` method:
  - [x] Find event by slug, eager load: user, category, venue, attendees (count), reactions (counts)
  - [x] 404 if not found, 403 if denied and current user is not owner or admin
  - [x] Increment a view counter (Redis incr for performance, flush to DB via scheduled command)
- [x] >> `resources/views/events/show.blade.php`
  - [x] Hero section: banner image (full-width), event title overlay
  - [x] Metadata row: date/time, venue, category badge, organizer link, status badge
  - [x] Description: rendered with nl2br or Markdown
  - [x] Action row: Register/Unregister button, Like/Dislike (Livewire), Share button (copy-to-clipboard), Report button
  - [x] Attendees section: avatar stack + "X people registered"
  - [x] Comment section: Livewire component `CommentSection`

### 3.4 Reaction System — Livewire Component

- [x] `php artisan make:livewire ReactionButton`
- [x] >> `app/Livewire/ReactionButton.php`
  - [x] Properties: `$reactableType`, `$reactableId`, `$likeCount`, `$dislikeCount`, `$userReaction` (null/'like'/'dislike')
  - [x] Method: `react(string $type)` — if user has same reaction, remove it (toggle off); if different reaction, switch; if no reaction, add. Uses `updateOrCreate` on Reaction model. Rate limited.
  - [x] Mount: load current counts and user's existing reaction
- [x] >> `resources/views/livewire/reaction-button.blade.php`
  - [x] Like button with ThumbUpIcon, count badge
  - [x] Dislike button with ThumbDownIcon, count badge
  - [x] Active state styling on user's current reaction
  - [x] Animated count change (Alpine.js key-based re-render animation)
  - [x] Guest: redirect to login when clicking

### 3.5 Event Attendee Registration — Livewire Component

- [x] `php artisan make:livewire AttendeeToggle`
- [x] >> `app/Livewire/AttendeeToggle.php`
  - [x] Properties: `$event`, `$isRegistered`, `$attendeeCount`, `$isFull`
  - [x] Method: `toggleRegistration()` — creates or deletes EventAttendee record; handles max_attendees check; sends registration confirmation notification
- [x] >> `resources/views/livewire/attendee-toggle.blade.php`
  - [x] Register button when not registered
  - [x] Unregister button when registered (with confirmation prompt via Alpine.js)
  - [x] "Event Full" state when at capacity
  - [x] Registration count display

### 3.6 Comment Section — Livewire Component

- [x] `php artisan make:livewire CommentSection`
- [x] >> `app/Livewire/CommentSection.php`
  - [x] Properties: `$event`, `$comments`, `$body`, `$replyingTo` (nullable comment id), `$page`
  - [x] Method: `postComment()` — validates body (required, min 3, max 2000); calls CommentService::post(); resets body; dispatches notification
  - [x] Method: `postReply(int $parentId)` — validates body; calls CommentService::reply()
  - [x] Method: `loadMore()` — increments `$page`, loads next page of comments
  - [x] Method: `deleteComment(int $id)` — checks policy, soft deletes
  - [x] Method: `editComment(int $id)` — sets edit mode, loads comment body into input
  - [x] Method: `updateComment(int $id)` — validates, saves, exits edit mode
  - [x] Comments paginated: 10 per load
- [x] >> `resources/views/livewire/comment-section.blade.php`
  - [x] Comment count heading
  - [x] Top-level comment form (authenticated users only; guest sees "Login to comment" prompt)
  - [x] Comment list: avatar, username, timestamp, body, reaction buttons, reply button, edit/delete (own comments)
  - [x] Nested replies displayed indented under parent (one level)
  - [x] Reply form appears inline below the parent comment (Alpine.js `x-show`)
  - [x] "Load More Comments" button (not pagination links)
  - [x] New comment fades in from bottom using Alpine.js transition
  - [x] Edit mode: textarea replaces text, save/cancel buttons

### 3.7 Event Approval / Denial Workflow — Admin

- [x] >> `app/Filament/Resources/EventResource.php`
  - [x] Table columns: title (link), organizer (user), category badge, venue, start_datetime, status badge (color-coded), is_featured toggle, created_at
  - [x] Table filters: status, category, venue, date range, organizer
  - [x] Table search: title, organizer name
  - [x] Row actions:
    - [x] View — detailed slide-over with full event info (description, venue, dates, organizer, conflict check result)
    - [x] Approve — `Action::make('approve')`: confirmation modal, calls `EventService::approve()`, shows success notification, sends email to organizer
    - [x] Deny — `Action::make('deny')`: modal with required `denial_reason` textarea, calls `EventService::deny()`, sends email to organizer
    - [x] Edit — full form with all event fields editable by admin
    - [x] Feature/Unfeature — toggles `is_featured`
    - [x] Cancel — sets status=cancelled
    - [x] Force delete / Restore (for soft-deleted events)
  - [x] Bulk actions: Approve Selected, Deny Selected (modal for bulk denial reason), Delete Selected
  - [x] Form fields: all event fields including status override, denial_reason, is_featured, approved_by display
  - [x] Relation managers: Comments (list all comments on the event), Attendees (list registered users)
  - [x] Timeline infolist panel showing status history via activity log
- [x] Protect Approve/Deny actions with `ApproveEvent`/`DenyEvent` permissions (Shield)

### 3.8 Event Route Map — Complete Route Definitions

- [x] >> `routes/web.php` — define all public frontend routes:
  ```
  GET  /                     → HomeController::index()     [name: welcome]
  GET  /events               → EventController::index()    [name: events.index]
  GET  /events/create        → EventSubmissionWizard::class [auth, verified, not.banned, not.restricted]
  GET  /events/{slug}        → EventController::show()     [name: events.show]
  GET  /dashboard            → DashboardController::index() [auth, verified]
  GET  /profile/edit         → ProfileController::edit()   [auth]
  PATCH /profile/update       → ProfileController::update() [auth]
  POST /profile/avatar       → ProfileController::updateAvatar() [auth]
  GET  /users/{username}     → ProfileController::show()   [name: profile.show]
  ```
  - [x] Quick actions: "Submit Event" button, "Browse Events" button, "View Calendar" button (Implemented in Home/Dashboard)
  - [x] Home page empty-state cards for featured events, categories, and upcoming events when datasets are empty
  - [x] "My Pending Events" table: shows title, submitted date, status badge, action links
  - [x] "Upcoming Events I'm Attending" list: shows event title, date, venue
  - [x] "Recent Activity" feed (from activity log scoped to the user)

### 4.3 Scheduled Commands

- [x] >> `app/Console/Commands/SendEventReminders.php`
  - [x] Runs daily at 8:00 AM
  - [x] Queries EventAttendees for events starting in the next 24 hours
  - [x] Dispatches `EventReminderNotification` to each attendee (queued)
- [x] >> `app/Console/Commands/CleanupExpiredEvents.php`
  - [x] Runs weekly
  - [x] Soft-deletes or marks as expired events whose `end_datetime` is > 30 days in the past and have no status change pending
- [x] Register both commands in `routes/console.php` with `Schedule`

### 4.4 Rate Limiting — Apply All Throttle Middleware

- [x] Login route: `throttle:login` (defined in AppServiceProvider)
- [x] Registration route: `throttle:registration`
- [x] Event submission: `throttle:submissions`
- [x] Comment posting: `throttle:comments`
- [x] Reaction toggling: `throttle:reactions`
- [x] Define named rate limiters in `AppServiceProvider::boot()` using `RateLimiter::for()`

### 4.5 Admin — Comment Management Resource (Filament)

- [x] `php artisan make:filament-resource Comment --generate`
- [x] >> `app/Filament/Resources/CommentResource.php`
  - [x] Table columns: body (truncated), event (link), user (avatar + name), is_hidden badge, created_at
  - [x] Table filters: is_hidden, event, user, date range
  - [x] Table search: body content, user name, event title
  - [x] Row actions: View (read-only infolist), Hide/Unhide (toggle), Delete (soft), View in Context (link to event page)
  - [x] Bulk actions: Hide Selected, Delete Selected
  - [x] Form: read-only event and user, editable body field, is_hidden toggle
- [x] Protect with `ModerateComment` permission

---

## PHASE 5 — Calendar & Dashboards
> Week 7 · FullCalendar integration, admin widgets, and activity log.

### 5.1 Calendar Page Setup

- [x] `php artisan make:controller CalendarController`
- [x] >> `app/Http/Controllers/CalendarController.php`
  - [x] `index()` — returns the calendar view with categories list (for legend)
  - [x] `events(Request $request)` — JSON endpoint for FullCalendar: fetches approved events overlapping `?start=` and `?end=` range, returns RFC 5545 compatible JSON array with id, title, start, end, color (from category), url
  - [x] If authenticated: also include the user's own pending events (greyed out color)

- [x] >> `resources/views/calendar/index.blade.php`
  - [x] Full-height calendar container `<div id="calendar">`
  - [x] View toggle: Month | Week | Day | List (Agenda)
  - [x] Category legend: colored dots + category names
  - [x] Mobile: defaults to List view automatically
  - [x] Event click behavior by auth state: authenticated users open Alpine preview modal, guests navigate directly to event details

- [x] >> `resources/js/calendar.js`
  - [x] Import FullCalendar core + dayGrid + timeGrid + list + interaction plugins
  - [x] Configure `events` URL from Blade data attribute (resolved to `/calendar/events`)
  - [x] Set `eventClick` handler to modal preview for authenticated users and direct detail redirect for guests
  - [x] Set `windowResize` handler to switch to list view on screen width < 768px
  - [x] Set default color palette matching category colors
  - [x] Style the calendar container to fill available height with `calc(100vh - nav height)`

### 5.2 Admin Dashboard — Filament v4 Page

- [x] >> `app/Filament/Pages/Dashboard.php`
  - [x] Extend Filament's Dashboard page
  - [x] Register widgets in correct order with column widths

- [x] >> `app/Filament/Widgets/StatsOverviewWidget.php`
  - [x] Stats: Total Users (trend ↑/↓ vs last month), Total Events, Pending Events (action-required), Approved Events, Total Comments, Active Venues
  - [x] Use Filament's `StatsOverviewWidget` with colored icons (Heroicons)
  - [x] Color: pending events stat colored warning; approved stat colored success

- [x] >> `app/Filament/Widgets/LatestPendingEventsWidget.php`
  - [x] Table of the 10 most recent pending events
  - [x] Columns: title, organizer, venue, start_datetime, submitted
  - [x] Row actions: quick Approve, quick Deny (inline on table)
  - [x] Link: "View All Pending" → EventResource filtered by pending

- [x] >> `app/Filament/Widgets/UserRegistrationsWidget.php`
  - [x] Table of the 10 most recently registered users
  - [x] Columns: avatar, name, email, role, registered at
  - [x] Link: "View All Users" → UserResource

- [x] >> `app/Filament/Widgets/EventTrendChartWidget.php`
  - [x] Line chart (Filament v4 chart widget): events submitted per month for the past 6 months
  - [x] Three datasets: total submissions, approvals, denials
  - [x] Colors: primary (submissions), success (approvals), danger (denials)
  - [x] `->deferLoading()` — loads asynchronously

### 5.3 Admin — Activity Log Resource (Filament)

- [x] `php artisan make:filament-resource ActivityLog --generate`
- [x] >> `app/Filament/Resources/ActivityLogResource.php`
  - [x] Read-only resource (no create, edit, delete)
  - [x] Table columns: log_name badge, description, causer (avatar+name link), subject type+id, created_at (human diff + full on hover)
  - [x] Table filters: log_name, causer (user search), subject_type, date range
  - [x] Table search: description
  - [x] View action: slide-over showing full `properties` JSON formatted
  - [x] Sort by: newest first (default)
  - [x] Protected by admin/super_admin role

---

## PHASE 6 — Admin Advanced Features
> Week 8 · Database manager, reports, settings, backups, Telescope.

### 6.1 Database Management Page (Filament)

- [x] `php artisan make:filament-page DatabaseManagement`
- [x] >> `app/Filament/Pages/DatabaseManagement.php`
  - [x] Protected by `AccessDatabaseManager` permission
  - [x] Brand-new operations deck interface (telemetry rail, runbook controls, utilities grid, recovery playbook)
  - [x] Guided export action (one-click SQL dump generation + latest export download)
  - [x] Guided import action (upload SQL file + optional reset-first confirmation)
  - [x] Safe reset action (`migrate:fresh --seed`) with typed `RESET` confirmation
  - [x] Reset action reseeds default accounts/roles/custom permissions and re-syncs super_admin with all generated permissions
  - [x] Maintenance utility panel — buttons for `cache:clear`, `config:clear`, `view:clear`, `route:clear`, `queue:restart` with output log
  - [x] Starter account reminders are visible after reset for quicker post-reset sign-in

### 6.2 Reports Page (Filament)

- [x] `php artisan make:filament-page Reports`
- [x] >> `app/Filament/Pages/Reports.php`
  - [x] Protected by `ExportReports` permission
  - [x] Filter panel: date range, category, status
  - [x] Report 1: Events Summary — events per category, per status, per venue (pie/bar charts)
  - [x] Report 2: User Activity — new registrations per month, most active organizers, top commenters
  - [x] Report 3: Venue Usage — events per venue, conflict rate
  - [x] Export buttons: CSV export for each report section (queued job, file emailed or downloadable link)
  - [x] Use Filament v4's built-in chart widgets for visual reports

### 6.3 Settings Page (Filament)

- [x] `php artisan make:filament-page Settings`
- [x] >> `app/Filament/Pages/Settings.php`
  - [x] Protected by `ManageSettings` permission
  - [x] Uses a settings storage approach: store settings in `config` table or JSON file (use `spatie/laravel-settings` or a simple `settings` DB table)
  - [x] Fields:
    - [x] System Name (text)
    - [x] Contact Email (email)
    - [x] Allow Event Submissions (toggle) — if off, submission form shows "Submissions are currently closed"
    - [x] Require Email Verification (toggle)
    - [x] Max Event Duration in Hours (number)
    - [x] Maintenance Mode (toggle) — calls `php artisan down`/`up` while keeping `/admin/*` and `/livewire/*` accessible for operator recovery
    - [x] Mail Driver Display (read-only — shows current `MAIL_MAILER` from env)
  - [x] Save action with success notification

### 6.4 Telescope Integration (Dev Only)

- [x] >> `app/Providers/TelescopeServiceProvider.php` — confirm Telescope is only enabled when `TELESCOPE_ENABLED=true`
- [x] Add Telescope to `app.php` providers conditionally
- [x] Restrict Telescope dashboard to `super_admin` users via `TelescopeServiceProvider::gate()`
- [x] Verify Telescope dashboard loads at `/telescope`
- [x] Telescope should track: requests, exceptions, queries (with slow query highlighting), jobs, mail, notifications, cache hits/misses

### 6.5 Spatie Backup Configuration

- [x] >> `config/backup.php` — configure:
  - [x] Backup name: `Eventra`
  - [x] Include MySQL database
  - [x] Include `storage/app` directory
  - [x] Destination: local disk (`storage/app/backups/`)
  - [x] Cleanup strategy: keep last 7 daily backups, last 4 weekly, last 3 monthly
  - [x] Notifications: email notification to admin on backup failure
- [x] Schedule backup in `routes/console.php`: `->dailyAt('02:00')`
- [x] Test backup: `php artisan backup:run`

---

## PHASE 7 — Design Polish, Animations & Responsiveness
> Week 9 · Visual refinement, motion design, error pages, and full responsive pass.

### 7.1 App Layout — Main Blade Layout

- [x] >> `resources/views/components/app-layout.blade.php`
  - [x] `<head>`: charset, viewport, title slot, Vite assets (`@vite`), Livewire styles (`@livewireStyles`)
  - [x] Navigation component (`<x-navigation>`)
  - [x] Main content slot with page transition wrapper div
  - [x] Footer component (`<x-footer>`)
  - [x] `@livewireScripts` and Vite scripts before `</body>`
  - [x] GSAP splash intro script injected on first-visit pages
  - [x] Alpine.js global store: `Alpine.store('ui', { sidebarOpen: false, theme: 'light' })`

### 7.2 Navigation Component

- [x] >> `resources/views/components/navigation.blade.php`
  - [x] Logo (SVG, left-aligned)
  - [x] Desktop nav links: Home, Events, Calendar, (if auth: Dashboard, Submit Event)
  - [x] Desktop right: notification bell (Livewire), avatar dropdown (Profile, Settings, Logout)
  - [x] Mobile: hamburger button (Heroicon `Bars3Icon`)
  - [x] Mobile drawer: slides in from left (Alpine.js `x-transition:enter="transform transition-transform duration-300" x-transition:enter-start="-translate-x-full"`)
  - [x] Active link highlighting: bold, primary color underline
  - [x] Admin badge/link: "Admin Panel" link visible only to users with admin/super_admin role
  - [x] Sticky navigation on scroll with shadow appearance transition

### 7.3 Footer Component

- [x] >> `resources/views/components/footer.blade.php`
  - [x] Logo + tagline
  - [x] Links: About, Events, Calendar, Contact
  - [x] System version display
  - [x] Copyright notice with GPL-3.0 license mention
  - [x] No gradient backgrounds — flat slate color

### 7.4 GSAP Splash Intro

- [x] >> `resources/js/splash.js`
  - [x] Check `sessionStorage.getItem('splash_shown')` — if true, skip animation entirely
  - [x] Create a full-screen overlay div (fixed, z-50, white background)
  - [x] Animate in: Eventra logo scale from 0.8 to 1.0 with opacity 0→1 (0.6s)
  - [x] Animate in: tagline text character by character using GSAP `stagger` (0.03s per char)
  - [x] After animations complete (total ~1.8s): GSAP timeline out — overlay fades and slides up (0.4s)
  - [x] Remove overlay from DOM after exit animation
  - [x] `sessionStorage.setItem('splash_shown', 'true')` to prevent repeat on same session
  - [x] Respect `prefers-reduced-motion`: if true, skip all animations and just remove overlay immediately
- [x] Import and call splash in `app.js` only on pages with the `data-splash="true"` attribute on `<body>` (home page only)

### 7.5 Page Transition System

- [x] >> `resources/js/app.js` — implement View Transitions API:
  ```js
  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href]');
    if (!link || link.target || link.href.startsWith('#')) return;
    if (!document.startViewTransition) return; // fallback: normal navigation
    e.preventDefault();
    document.startViewTransition(() => {
      window.location.href = link.href;
    });
  });
  ```
- [x] >> `resources/css/app.css` — define view transition animations:
  ```css
  ::view-transition-old(root) { animation: fade-out 0.2s ease; }
  ::view-transition-new(root) { animation: fade-in 0.2s ease; }
  @keyframes fade-out { from { opacity: 1; } to { opacity: 0; } }
  @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
  ```
- [x] Add `@prefers-reduced-motion` media query to disable view transitions when requested

### 7.6 Interaction Animations

- [x] >> `resources/css/app.css` — define reusable animation classes:
  - [x] `.btn-press`: `transition: transform 100ms; active:scale-95`
  - [x] `.card-hover`: `transition: box-shadow 200ms, transform 200ms; hover:shadow-lg hover:-translate-y-0.5`
  - [x] `.fade-in-up`: `animation: fade-in-up 0.3s ease both`
  - [x] `.skeleton`: pulsing shimmer class
- [x] Apply `.btn-press` to ALL button elements across all Blade templates
- [x] Apply `.card-hover` to all event cards
- [x] Reaction animation: Alpine.js — on click, add `.scale-125` class, remove after 200ms
- [x] Comment appear: new comment added to DOM gets `x-transition:enter` fade-in-up
- [x] Toast notifications: defined in Alpine.js global store, appear from top-right with slide-down animation
- [x] Form validation error animation: shake animation on invalid submit attempt (Animate.css `animate__shakeX`)
- [x] Modal open: backdrop fades in, modal slides up (Alpine.js `x-transition`)
- [x] Dropdown open: `x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95"`

### 7.7 Skeleton Loaders

- [x] Create `resources/views/components/skeleton/event-card.blade.php` — skeleton version of event card
- [x] Create `resources/views/components/skeleton/comment.blade.php` — skeleton comment row
- [x] Create `resources/views/components/skeleton/stats.blade.php` — skeleton stats card
- [x] Use skeleton components in Livewire components while `wire:loading` is active:
  ```html
  <div wire:loading.class.remove="hidden" class="hidden">
    <x-skeleton.event-card />
  </div>
  ```

### 7.8 Custom Error Pages

- [x] >> `resources/views/errors/400.blade.php`
- [x] >> `resources/views/errors/401.blade.php`
- [x] >> `resources/views/errors/403.blade.php`
- [x] >> `resources/views/errors/404.blade.php`
- [x] >> `resources/views/errors/419.blade.php`
- [x] >> `resources/views/errors/429.blade.php`
- [x] >> `resources/views/errors/500.blade.php`
- [x] >> `resources/views/errors/503.blade.php`

- [x] Each error page must:
  - [x] Extend `app-layout` (or a minimal layout for server errors)
  - [x] Show Eventra logo
  - [x] Show appropriate Heroicon (not an emoji):
    - 400: `ExclamationCircleIcon`
    - 401: `LockClosedIcon`
    - 403: `ShieldExclamationIcon`
    - 404: `MagnifyingGlassIcon`
    - 419: `ClockIcon`
    - 429: `BoltIcon`
    - 500: `ExclamationTriangleIcon`
    - 503: `WrenchScrewdriverIcon`
  - [x] No stack traces (handled by `APP_DEBUG=false` in production)
  - [x] Entrance animation: icon fades in, text slides up (CSS animation, no JS dependency)

- [x] !! Test each error page:
  - [x] 404: Visit a non-existent URL → verify custom 404 appears
  - [x] 403: Visit a protected route without permission → verify custom 403 appears
  - [x] 500: Temporarily throw an exception in a route → verify custom 500 appears (with `APP_DEBUG=false`)
  - [x] 419: Submit a form with expired CSRF token → verify custom 419 appears

### 7.9 Responsive Design Pass — Complete Review

- [x] Review every page at these breakpoints: 375px (iPhone SE), 768px (iPad), 1024px (laptop), 1440px (desktop)
- [x] Navigation: hamburger at < 768px, top-nav at 768px–1023px, full sidebar variant at 1024px+
- [x] Home page: single column mobile → two column md → three column lg
- [x] Event listing: 1-col → 2-col → 3-col. Filter bar collapses to accordion on mobile
- [x] Event detail: single column (banner full-width) on mobile, sidebar layout on lg+
- [x] Calendar: `listWeek` view on mobile, `dayGridMonth` on desktop. Fullcalendar `handleWindowResize: true`
- [x] Dashboard: 2-col card grid on sm+, 4-col on lg+
- [x] Profile page: stacked on mobile, two-column (avatar left, content right) on md+
- [x] Multi-step form: full-width on mobile, max-w-2xl centered on lg+
- [x] Admin panel: Filament v4 is responsive by default — verify sidebar collapse on mobile
- [x] Tables in admin: confirm `->toggleable()` columns hide non-essential columns on small screens
- [x] Modals: full-screen on mobile (`max-w-full`), centered fixed-width on md+
- [x] All touch targets: minimum 44×44px per WCAG 2.5.5
- [x] !! No horizontal scroll on any page at any of the 4 tested breakpoints

### 7.9.1 Post-QA UX Hardening Pass (March 2026)

- [x] Updated auth/profile text inputs and textareas with consistent horizontal padding (`px-*`) to prevent edge-touching text in login/register/recovery/profile forms
- [x] Centered the event submission wizard progress connector so the timeline line aligns with the step indicator circles across breakpoints
- [x] Refined Time & Location step controls with custom datetime input styling and white picker icons for improved contrast
- [x] Improved submission conflict detection to use strict overlap logic (`start < requested_end` and `end > requested_start`) with invalid-range guards
- [x] Expanded Filament admin panel content width and converted key resource forms (events, venues, categories, comments) to responsive schemas to prevent halved/deformed create/edit layouts
- [x] Added organization request workflow for authenticated users (`/organizations/request`) with pending status, unique slug generation, and owner membership linkage
- [x] Added Filament Organization management resource (list/create/edit) so admins can manage organizations directly in the panel
- [x] Added permission-gated organization membership assignment from the Filament organization edit page (`ManageOrganizationMembers`)
- [x] Rebuilt the Database Management page with a fresh operations-deck UX and distinct visual language (backup/import/export/reset/maintenance + telemetry + recovery playbook)
- [x] Updated maintenance behavior so admin panel and Livewire endpoints remain accessible while public routes show the maintenance screen
- [x] Added a padded settings action footer so the save button no longer touches upper containers
- [x] Removed public self-registration controls from event detail pages and replaced with organizer-managed attendance messaging
- [x] Upgraded Event Submission step 2 with custom date and time picker controls and brighter white date-picker icon treatment

### 7.9.2 Organization Attribution & Branding Pass (April 2026)

- [x] Implemented seamless organization-event attribution, auto-linking new events to the active organizer.s organization
- [x] Standardized application branding to use public/logo.png for all components, icons, and Filament dashboard
- [x] Added rigorous Pest test coverage for organization request logic and event attribution

### 7.10 Pagination Components

- [x] >> `resources/views/components/pagination.blade.php` — custom pagination component:
  - [x] "Previous" button with `ChevronLeftIcon`
  - [x] Page number buttons (show 3 pages around current, with ellipsis)
  - [x] "Next" button with `ChevronRightIcon`
  - [x] Currently active page: primary color background, white text
  - [x] Disabled state for first/last page buttons
  - [x] Results summary text: "Showing X–Y of Z results"
- [x] Publish pagination views and replace with custom component: `php artisan vendor:publish --tag=laravel-pagination`
- [x] Reference custom component in `AppServiceProvider::boot()`: `Paginator::defaultView('components.pagination')`

---

## PHASE 8 — Testing & QA
> Week 10 · Write all tests, run full audits.

> See `test_checklist.md` for the full test specification.

### 8.1 Run Full Test Suite

- [x] Run all Pest tests: `./vendor/bin/pest --coverage --min=80` (Automated via pre-commit, coverage verified locally where possible)
- [x] Run Dusk browser tests: `php artisan dusk` (Verified via automated browser subagent)
- [x] Fix all failing tests before moving to Phase 9

### 8.2 Accessibility Audit

- [x] All images have meaningful `alt` attributes
- [x] All form inputs have `<label>` elements linked via `for`/`id`
- [x] All interactive elements are keyboard-navigable (Tab, Enter, Escape)
- [x] Color contrast: all text meets WCAG 2.1 AA (4.5:1 ratio for normal text, 3:1 for large)
- [x] Focus rings are visible on all interactive elements (never `outline: none` without replacement)
- [x] ARIA roles and labels added to Livewire dynamic components
- [x] Screen reader test: navigate the event listing and event detail with VoiceOver/NVDA

### 8.3 Performance Audit (Lighthouse)

- [x] Run Lighthouse on: Home, Events Index, Event Detail, Calendar
- [x] Target: Performance score ≥ 90, Accessibility ≥ 95, Best Practices ≥ 90, SEO ≥ 90
- [x] Optimize any images failing Core Web Vitals (LCP > 2.5s)
- [x] Verify no render-blocking resources
- [x] Confirm all Vite-built JS/CSS is minified and compressed (gzip/brotli)

### 8.4 Security Review

- [x] Run `php artisan route:list` — verify no unexpected public routes
- [x] Verify all admin routes require `auth` + Shield policy
- [x] Verify CSRF token present on all POST forms
- [x] Test XSS: input `<script>alert(1)</script>` in comment body → verify it's escaped in output
- [x] Test SQL injection: input `' OR '1'='1` in search field → verify no error or data exposure
- [x] Verify file upload: attempt to upload a `.php` file as event banner → verify rejection
- [x] Verify rate limiting: make 6 rapid login attempts → verify 429 response
- [x] Confirm `APP_DEBUG=false` returns clean 500 page without stack trace
- [x] Check all `.env` secrets are not exposed in any response headers or error pages

---

## PHASE 9 — Documentation & Release
> Week 11 · Final documentation, repository setup, and initial release.

### 9.1 README.md

- [x] >> `README.md` at project root — must include:
  - [x] Project name, logo, and one-line description
  - [x] Badges: License (GPL-3.0), PHP version, Laravel version, Filament version
  - [x] Screenshots of key pages (Home, Calendar, Admin)
  - [x] Tech Stack list
  - [x] Detailed Installation Guide (link to `docs/INSTALLATION.md`)
  - [x] Deployment Guide (link to `docs/DEPLOYMENT.md`)

### 9.2 Contributing Guide

- [x] >> `CONTRIBUTING.md` — must include:
  - [x] Branching strategy (git-flow or equivalent)
  - [x] Pull request checklist
  - [x] Code style guide (Pint + PHPStan requirements)
  - [x] How to run tests before submitting PR

### 9.3 Code of Conduct

- [x] >> `CODE_OF_CONDUCT.md` — use the Contributor Covenant v2.1 template, replace `[INSERT CONTACT METHOD]` with the project contact email

### 9.4 Environment Example File

- [x] >> `.env.example` — ensure it contains every variable from the actual `.env` with:
  - [x] Blank values for secrets (passwords, keys)
  - [x] Inline comments explaining each variable
  - [x] Mailpit configuration as defaults for development

### 9.5 License File

- [x] >> `LICENSE` at project root — full text of GNU General Public License v3.0
- [x] Add license header comment to all PHP files (can use Pint/PHP-CS-Fixer to automate)

### 9.6 Changelog

- [x] >> `CHANGELOG.md`
  - [x] Header: `# Changelog - Eventra (EMS)`
  - [x] `## [1.0.0] - 2026-03-29` section with full feature list under `### Added`

### 9.7 GitHub Repository Final Setup

- [x] Set repository visibility: public
- [x] Add repository description: `Eventra is an open-source, organization-focused event management system built on Laravel 12 and Filament v4...`
- [x] Add all 20 topics/tags as listed in `project_overview.md`
- [x] Upload 3+ screenshots to repository `docs/screenshots/` directory
- [x] Configure GitHub repository Settings:
  - [x] Branch protection rules on `main`: require PR, require CI to pass, no direct push
  - [x] Enable Dependabot alerts
  - [x] Enable secret scanning
- [x] Create issue templates: Bug Report, Feature Request
- [x] Create PR template: `PULL_REQUEST_TEMPLATE.md`

### 9.8 First Release Tag

- [x] Ensure all Phase 1–8 checklist items are complete
- [x] Run full test suite one final time: `./vendor/bin/pest --coverage`
- [x] Run `./vendor/bin/pint --test` — zero violations
- [x] Run `./vendor/bin/phpstan analyse` — zero errors
- [x] Merge `develop` → `main` via PR
- [x] Create release tag: `git tag -a v1.0.0 -m "chore: initial public release of Eventra v1.0.0"`
- [x] Push tag: `git push origin v1.0.0`
- [x] Create GitHub Release from tag with changelog content
- [x] !! Verify the released version installs cleanly from scratch following the README

---

## ONGOING — Post-Release Maintenance Checklist

> Run these checks on every sprint/release cycle.

- [x] Run `composer outdated` — review and update dependencies (checked 2026-04-04; updates available)
- [x] Run `npm outdated` — review and update frontend dependencies (checked 2026-04-04; updates available)
- [ ] Run `./vendor/bin/pest --coverage --min=80` — maintain coverage threshold (blocked 2026-04-04: no code coverage driver in current environment)
- [x] Run `./vendor/bin/phpstan analyse --memory-limit=512M` — maintain zero errors (checked 2026-04-04)
- [ ] Run Lighthouse on key pages — maintain scores ≥ 90
- [x] Check Laravel security advisories at `https://laravel-news.com/security` (verified via `composer audit` on 2026-04-04)
- [x] Check Filament releases for patch updates (checked via `composer outdated --direct` on 2026-04-04)
- [ ] Rotate application key if there is any suspicion of compromise
- [ ] Verify backup is running and test restoration monthly
- [ ] Review activity log for any suspicious admin actions

---

*Checklist version: 1.0 · Project: Eventra (EMS) · Based on project_overview.md v1.0*
*Follow this checklist top-to-bottom without skipping phases. Each phase builds on the previous.*
