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

- [ ] Confirm PHP version: `php -v` → must show **8.3.x**
- [ ] Confirm Composer version: `composer -V` → must show **2.x**
- [ ] Confirm Node.js version: `node -v` → must show **v20.x** or higher
- [ ] Confirm npm version: `npm -v` → must show **10.x** or higher
- [ ] Confirm MySQL is running: `mysql -u root -p` → must connect successfully
- [ ] Create the project database: `CREATE DATABASE eventra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
- [ ] Create a separate test database: `CREATE DATABASE eventra_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
- [ ] Confirm Redis is running: `redis-cli ping` → must return `PONG`
- [ ] Install Mailpit: download binary from `https://github.com/axllent/mailpit/releases` or via `brew install mailpit` (macOS) / Docker
- [ ] Verify Mailpit SMTP available on port `1025` and Web UI on port `8025`
- [ ] Install Python (for pre-commit): `python --version` → must show **3.8+**
- [ ] Install the `pre-commit` Python package: `pip install pre-commit`
- [ ] !! Ensure all above checks pass before proceeding

---

### 1.2 Laravel 12 Project Initialization

- [ ] Create the Laravel 12 project: `composer create-project laravel/laravel eventra "^12.0"`
- [ ] Enter project directory: `cd eventra`
- [ ] Initialize Git repository: `git init`
- [ ] Create `.gitignore` entry additions: confirm `/vendor`, `/node_modules`, `.env`, `/storage/*.key`, `/public/hot`, `/public/storage` are present
- [ ] Copy `.env.example` to `.env`: `cp .env.example .env`
- [ ] Generate application key: `php artisan key:generate`
- [ ] !! Confirm `APP_KEY` is populated in `.env`

---

### 1.3 Configure `.env` for Development

- [ ] Set `APP_NAME=Eventra`
- [ ] Set `APP_ENV=local`
- [ ] Set `APP_DEBUG=true`
- [ ] Set `APP_URL=http://localhost:8000`
- [ ] Set `APP_TIMEZONE=Asia/Manila`
- [ ] Set `DB_CONNECTION=mysql`
- [ ] Set `DB_HOST=127.0.0.1`
- [ ] Set `DB_PORT=3306`
- [ ] Set `DB_DATABASE=eventra`
- [ ] Set `DB_USERNAME=root` (or your local MySQL user)
- [ ] Set `DB_PASSWORD=` (your local MySQL password)
- [ ] Set `CACHE_STORE=redis`
- [ ] Set `SESSION_DRIVER=redis`
- [ ] Set `SESSION_LIFETIME=120`
- [ ] Set `SESSION_SECURE_COOKIE=false`
- [ ] Set `QUEUE_CONNECTION=redis`
- [ ] Set `REDIS_HOST=127.0.0.1`
- [ ] Set `REDIS_PASSWORD=null`
- [ ] Set `REDIS_PORT=6379`
- [ ] Set `MAIL_MAILER=smtp`
- [ ] Set `MAIL_HOST=127.0.0.1`
- [ ] Set `MAIL_PORT=1025`
- [ ] Set `MAIL_USERNAME=null`
- [ ] Set `MAIL_PASSWORD=null`
- [ ] Set `MAIL_ENCRYPTION=null`
- [ ] Set `MAIL_FROM_ADDRESS="noreply@eventra.local"`
- [ ] Set `MAIL_FROM_NAME="${APP_NAME}"`
- [ ] Set `FILESYSTEM_DISK=local`
- [ ] Set `FILAMENT_FILESYSTEM_DISK=public`
- [ ] Set `TELESCOPE_ENABLED=true`
- [ ] !! Run `php artisan config:clear` and verify no config errors

---

### 1.4 Install Core PHP Dependencies

- [ ] Install Filament v4: `composer require filament/filament:"^4.0"`
- [ ] Install Filament Shield v4: `composer require bezhansalleh/filament-shield:"^4.0"`
- [ ] Install Spatie Laravel Permission v6: `composer require spatie/laravel-permission:"^6.0"`
- [ ] Install Spatie Laravel Activity Log v4: `composer require spatie/laravel-activitylog:"^4.0"`
- [ ] Install Spatie Laravel Media Library v11: `composer require spatie/laravel-medialibrary:"^11.0"`
- [ ] Install Spatie Laravel Backup: `composer require spatie/laravel-backup`
- [ ] Install Laravel Horizon v5: `composer require laravel/horizon:"^5.0"`
- [ ] Install Laravel Telescope v5 (dev only): `composer require laravel/telescope:"^5.0" --dev`
- [ ] Install Laravel Pint (dev): `composer require laravel/pint --dev`
- [ ] Install Larastan/PHPStan (dev): `composer require larastan/larastan:"^3.0" --dev`
- [ ] Install Rector (dev): `composer require rector/rector:"^2.0" --dev`
- [ ] Install Pest v3 (dev): `composer require pestphp/pest:"^3.0" --dev --with-all-dependencies`
- [ ] Install Pest Laravel Plugin (dev): `composer require pestphp/pest-plugin-laravel:"^3.0" --dev`
- [ ] Install Laravel Dusk (dev): `composer require laravel/dusk:"^8.0" --dev`
- [ ] Install lab404/laravel-impersonate: `composer require lab404/laravel-impersonate`
- [ ] !! Run `composer install` and confirm no dependency conflicts

---

### 1.5 Publish Package Assets & Run Initial Setup

- [ ] Publish Filament v4 assets: `php artisan filament:install --panels`
  - [ ] When prompted for panel ID, enter: `admin`
  - [ ] When prompted for panel path, enter: `admin`
- [ ] Publish Spatie Permission migrations: `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"`
- [ ] Publish Spatie Activity Log migrations: `php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"`
- [ ] Publish Spatie Activity Log config: `php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-config"`
- [ ] Publish Spatie Media Library migrations: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"`
- [ ] Publish Spatie Media Library config: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-config"`
- [ ] Install Telescope: `php artisan telescope:install`
- [ ] Publish Horizon assets: `php artisan horizon:install`
- [ ] Install Pest: `php artisan pest:install`
- [ ] Install Dusk: `php artisan dusk:install`
- [ ] Install Filament Shield: `php artisan shield:install`
- [ ] Publish Laravel Backup config: `php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"`
- [ ] Link storage: `php artisan storage:link`

---

### 1.6 Configure the Filament Admin Panel

- [ ] >> Open `app/Providers/Filament/AdminPanelProvider.php`
- [ ] Set the panel path to `admin`
- [ ] Set the panel login page to use Filament's default auth
- [ ] Enable dark mode toggle: `->darkMode(true)` (optional, per design)
- [ ] Set brand name: `->brandName('Eventra')`
- [ ] Set brand logo: `->brandLogo(asset('images/logo.svg'))`
- [ ] Configure colors to match the design palette:
  ```php
  ->colors([
      'primary' => Color::hex('#4F46E5'),
      'gray'    => Color::Slate,
      'danger'  => Color::hex('#DC2626'),
      'success' => Color::hex('#16A34A'),
      'warning' => Color::hex('#D97706'),
  ])
  ```
- [ ] Register all Resources: EventResource, UserResource, CommentResource, CategoryResource, VenueResource, ActivityLogResource
- [ ] Register all Pages: Dashboard, DatabaseManager, Reports, Settings
- [ ] Register all Widgets: StatsOverviewWidget, LatestPendingEventsWidget, UserRegistrationsWidget, EventTrendChartWidget
- [ ] Add Shield plugin: `->plugin(FilamentShieldPlugin::make())`
- [ ] Add impersonate plugin integration
- [ ] Set navigation groups:
  - `Content Management` — Events, Comments, Categories, Venues
  - `User Management` — Users, Roles, Permissions
  - `System` — Activity Log, Database Manager, Reports, Settings
- [ ] !! Test that `/admin/login` loads without errors

---

### 1.7 Configure Spatie Laravel Permission

- [ ] >> Open `config/permission.php`
- [ ] Confirm `models.role` and `models.permission` point to correct models
- [ ] Confirm `table_names` matches migration table names
- [ ] Set `cache.expiration_time` to `60` (minutes)
- [ ] Add `HasRoles` trait to `app/Models/User.php`
- [ ] Add `HasPanelShield` trait to `app/Models/User.php` (Filament Shield requirement)
- [ ] Add `InteractsWithMedia` trait to `app/Models/User.php` (Spatie Media Library)
- [ ] Add `HasActivityLog` or `LogsActivity` trait consideration to relevant models

---

### 1.8 Database Migrations — Create All Tables

> Create all migration files before running any. Order matters due to foreign key constraints.

**Create migrations in this exact order:**

- [ ] `php artisan make:migration create_categories_table`
- [ ] `php artisan make:migration create_venues_table`
- [ ] `php artisan make:migration modify_users_table_add_eventra_fields` (add username, bio, avatar, status, deleted_at to existing users table)
- [ ] `php artisan make:migration create_events_table`
- [ ] `php artisan make:migration create_comments_table`
- [ ] `php artisan make:migration create_reactions_table`
- [ ] `php artisan make:migration create_event_attendees_table`

**Define each migration schema:**

- [ ] `categories`: id, name, slug (unique), description (nullable), color (nullable, varchar 7), icon (nullable, varchar 50), timestamps
- [ ] `venues`: id, name, location, capacity (int), description (nullable text), is_available (boolean, default true), timestamps
- [ ] `users` modify: add `username` (varchar 100, unique, after name), `bio` (text, nullable), `status` (enum: active/restricted/banned, default active), `deleted_at` (timestamp, nullable)
- [ ] `events`: id, user_id (FK→users), category_id (FK→categories), venue_id (FK→venues), title, slug (unique), description (longtext), banner (nullable), start_datetime, end_datetime, status (enum: pending/approved/denied/cancelled, default pending), is_featured (boolean, default false), max_attendees (nullable int), denial_reason (nullable text), approved_by (nullable FK→users), approved_at (nullable timestamp), timestamps, deleted_at
- [ ] `comments`: id, event_id (FK→events), user_id (FK→users), parent_id (nullable FK→comments, self-referential), body (text), is_hidden (boolean, default false), hidden_by (nullable FK→users), hidden_at (nullable timestamp), timestamps, deleted_at
- [ ] `reactions`: id, reactable_type (varchar 255), reactable_id (bigint), user_id (FK→users), type (enum: like/dislike), timestamps. Add unique index on (reactable_type, reactable_id, user_id)
- [ ] `event_attendees`: id, event_id (FK→events), user_id (FK→users), status (enum: registered/attended/cancelled, default registered), registered_at (timestamp), timestamps. Add unique index on (event_id, user_id)

**Add database indexes:**

- [ ] Add index on `events.status`
- [ ] Add index on `events.start_datetime`
- [ ] Add index on `events.user_id`
- [ ] Add index on `events.venue_id`
- [ ] Add index on `events.category_id`
- [ ] Add index on `events.slug`
- [ ] Add index on `comments.event_id`
- [ ] Add index on `comments.user_id`
- [ ] Add index on `reactions.reactable_type, reactions.reactable_id` (composite)
- [ ] Add index on `users.username`
- [ ] Add index on `users.status`

- [ ] !! `php artisan migrate` — confirm all migrations run without errors
- [ ] Verify all tables exist in MySQL: `SHOW TABLES;`

---

### 1.9 Eloquent Models — Define All Models

- [ ] >> `app/Models/Category.php`
  - [ ] `$fillable`: name, slug, description, color, icon
  - [ ] `$casts`: none special
  - [ ] Relationship: `hasMany(Event::class)`
  - [ ] Scope: `scopeOrdered()` for display ordering

- [ ] >> `app/Models/Venue.php`
  - [ ] `$fillable`: name, location, capacity, description, is_available
  - [ ] `$casts`: is_available → boolean
  - [ ] Relationship: `hasMany(Event::class)`

- [ ] >> `app/Models/User.php`
  - [ ] Add `SoftDeletes` trait
  - [ ] Add `HasRoles` trait (Spatie)
  - [ ] Add `HasPanelShield` trait (Filament Shield)
  - [ ] Add `InteractsWithMedia` trait (Spatie Media Library)
  - [ ] Add `LogsActivity` trait (Spatie Activity Log)
  - [ ] `$fillable`: name, username, email, password, bio, status
  - [ ] `$hidden`: password, remember_token
  - [ ] `$casts`: email_verified_at → datetime, password → hashed, status → string
  - [ ] Relationships: `hasMany(Event::class)`, `hasMany(Comment::class)`, `hasMany(Reaction::class)`, `hasMany(EventAttendee::class)`
  - [ ] Scopes: `scopeActive()`, `scopeBanned()`, `scopeRestricted()`
  - [ ] Helper methods: `isBanned()`, `isRestricted()`, `isActive()`

- [ ] >> `app/Models/Event.php`
  - [ ] Add `SoftDeletes` trait
  - [ ] Add `LogsActivity` trait
  - [ ] Add `InteractsWithMedia` trait
  - [ ] `$fillable`: user_id, category_id, venue_id, title, slug, description, banner, start_datetime, end_datetime, status, is_featured, max_attendees, denial_reason, approved_by, approved_at
  - [ ] `$casts`: start_datetime → datetime, end_datetime → datetime, approved_at → datetime, is_featured → boolean
  - [ ] Relationships: `belongsTo(User::class)`, `belongsTo(Category::class)`, `belongsTo(Venue::class)`, `hasMany(Comment::class)`, `morphMany(Reaction::class)`, `hasMany(EventAttendee::class)`, `belongsTo(User::class, 'approved_by')`
  - [ ] Scopes: `scopeApproved()`, `scopePending()`, `scopeDenied()`, `scopeFeatured()`, `scopeUpcoming()`, `scopeSearch(string $query)`
  - [ ] Auto-generate slug from title using model observer or boot method
  - [ ] Accessor: `getStatusColorAttribute()` — returns Tailwind color class per status
  - [ ] Accessor: `getLikesCountAttribute()` — count likes
  - [ ] Accessor: `getDislikesCountAttribute()` — count dislikes
  - [ ] Method: `isFullyBooked()` — checks max_attendees vs registered count
  - [ ] Register media collections: `addMediaCollection('banner')->singleFile()`

- [ ] >> `app/Models/Comment.php`
  - [ ] Add `SoftDeletes` trait
  - [ ] `$fillable`: event_id, user_id, parent_id, body, is_hidden, hidden_by, hidden_at
  - [ ] `$casts`: is_hidden → boolean, hidden_at → datetime
  - [ ] Relationships: `belongsTo(Event::class)`, `belongsTo(User::class)`, `belongsTo(Comment::class, 'parent_id')` (parent), `hasMany(Comment::class, 'parent_id')` (replies), `morphMany(Reaction::class)`
  - [ ] Scope: `scopeTopLevel()` — where parent_id is null, `scopeVisible()` — where is_hidden is false

- [ ] >> `app/Models/Reaction.php`
  - [ ] `$fillable`: reactable_type, reactable_id, user_id, type
  - [ ] `$casts`: type → string
  - [ ] Relationships: `morphTo()` (reactable), `belongsTo(User::class)`

- [ ] >> `app/Models/EventAttendee.php`
  - [ ] `$fillable`: event_id, user_id, status, registered_at
  - [ ] `$casts`: registered_at → datetime, status → string
  - [ ] Relationships: `belongsTo(Event::class)`, `belongsTo(User::class)`

---

### 1.10 Service Layer — Create Core Services

- [ ] >> `app/Services/VenueConflictService.php`
  - [ ] Method: `hasConflict(int $venueId, Carbon $start, Carbon $end, ?int $excludeEventId = null): bool`
  - [ ] Queries events table for approved/pending events at the venue that overlap the given time window
  - [ ] Uses proper time overlap logic: `(start < requested_end) AND (end > requested_start)`
  - [ ] Excludes the event being edited (by `$excludeEventId`) to allow updating without false conflicts

- [ ] >> `app/Services/EventService.php`
  - [ ] Method: `submit(array $data, User $user): Event` — creates event with pending status, queues submission notification
  - [ ] Method: `approve(Event $event, User $admin): void` — sets status=approved, approved_by, approved_at, dispatches EventApproved event, queues email
  - [ ] Method: `deny(Event $event, User $admin, string $reason): void` — sets status=denied, denial_reason, dispatches EventDenied event, queues email
  - [ ] Method: `cancel(Event $event): void` — sets status=cancelled
  - [ ] Method: `generateSlug(string $title): string` — ensures unique slug

- [ ] >> `app/Services/CommentService.php`
  - [ ] Method: `post(array $data, User $user, Event $event): Comment` — creates comment, triggers notification to event owner
  - [ ] Method: `reply(array $data, User $user, Comment $parent): Comment` — creates reply, triggers notification to parent commenter
  - [ ] Method: `hide(Comment $comment, User $moderator): void` — sets is_hidden=true
  - [ ] Method: `delete(Comment $comment): void` — soft deletes

---

### 1.11 Model Observers

- [ ] `php artisan make:observer EventObserver --model=Event`
- [ ] >> `app/Observers/EventObserver.php`
  - [ ] `creating()` — auto-generate slug from title if not provided
  - [ ] `created()` — log activity "event submitted"
  - [ ] `updated()` — log activity "event updated / status changed"
  - [ ] `deleted()` — log activity "event deleted"
- [ ] Register EventObserver in `AppServiceProvider::boot()`

---

### 1.12 Policies — Create Authorization Policies

- [ ] `php artisan make:policy EventPolicy --model=Event`
- [ ] `php artisan make:policy CommentPolicy --model=Comment`
- [ ] `php artisan make:policy UserPolicy --model=User`

- [ ] >> `app/Policies/EventPolicy.php`
  - [ ] `viewAny()` — public (everyone can browse)
  - [ ] `view()` — public (except denied events are only visible to owner or admin)
  - [ ] `create()` — authenticated, not banned, not restricted
  - [ ] `update()` — owner (if pending) or admin/moderator
  - [ ] `delete()` — owner (if pending) or admin
  - [ ] `approve()` — admin/moderator with `ApproveEvent` permission
  - [ ] `deny()` — admin/moderator with `DenyEvent` permission

- [ ] >> `app/Policies/CommentPolicy.php`
  - [ ] `create()` — authenticated, not banned
  - [ ] `update()` — own comment only, within edit window (e.g., 15 minutes)
  - [ ] `delete()` — own comment, or admin/moderator
  - [ ] `hide()` — admin/moderator with `ModerateComment` permission

- [ ] >> `app/Policies/UserPolicy.php`
  - [ ] `ban()` — admin with `BanUser` permission, cannot ban another admin
  - [ ] `restrict()` — admin with `RestrictUser` permission
  - [ ] `impersonate()` — super_admin only

- [ ] Register all policies in `AuthServiceProvider`

---

### 1.13 Roles, Permissions & Seeders

- [ ] >> `database/seeders/RolesAndPermissionsSeeder.php`
  - [ ] Reset cached roles and permissions at top of seeder
  - [ ] Create custom permissions: `ApproveEvent`, `DenyEvent`, `BanUser`, `RestrictUser`, `ModerateComment`, `AccessDatabaseManager`, `ExportReports`, `ManageSettings`
  - [ ] Create roles: `super_admin`, `admin`, `moderator`, `event_organizer`, `member`, `restricted`, `banned`
  - [ ] Assign permissions to `admin` role: all event permissions + custom admin permissions
  - [ ] Assign permissions to `moderator` role: `ModerateComment`, `ViewAny:EventResource`, `View:EventResource`, `Update:EventResource`
  - [ ] `event_organizer` role: inherits member permissions + can create events
  - [ ] `member` role: can view events, post comments, react
  - [ ] `restricted` role: can view events and comments but cannot create events or comments
  - [ ] `banned` role: no frontend access

- [ ] >> `database/seeders/CategorySeeder.php`
  - [ ] Seed default categories: Academic, Cultural, Sports, Workshop, Seminar, Social, University-wide, Department-specific
  - [ ] Each with appropriate Heroicon name and hex color

- [ ] >> `database/seeders/VenueSeeder.php`
  - [ ] Seed example venues: Main Auditorium, Gymnasium, Conference Room A/B/C, Outdoor Amphitheater, Library Hall
  - [ ] Each with realistic capacity values

- [ ] >> `database/seeders/DatabaseSeeder.php`
  - [ ] Call `RolesAndPermissionsSeeder`
  - [ ] Call `CategorySeeder`
  - [ ] Call `VenueSeeder`
  - [ ] In dev only: call `DemoEventSeeder`

- [ ] `php artisan db:seed` — confirm seeders run without errors

---

### 1.14 Laravel Events & Listeners

- [ ] `php artisan make:event EventApproved`
- [ ] `php artisan make:event EventDenied`
- [ ] `php artisan make:event UserBanned`
- [ ] >> Each event class should accept the relevant model(s) in constructor
- [ ] `php artisan make:listener SendEventApprovedNotification --event=EventApproved`
- [ ] `php artisan make:listener SendEventDeniedNotification --event=EventDenied`
- [ ] `php artisan make:listener SendUserBannedNotification --event=UserBanned`
- [ ] Register all event-listener mappings in `EventServiceProvider` (or via `#[AsEventListener]` attribute in Laravel 12)

---

### 1.15 Frontend Build Pipeline (Vite + Tailwind CSS v4)

- [ ] Install Node dependencies: `npm install`
- [ ] Install Tailwind CSS v4: `npm install -D tailwindcss@^4.0 @tailwindcss/vite`
- [ ] Install Heroicons: `npm install @heroicons/vue` (or use Blade Icons for server-rendered)
- [ ] Install Animate.css: `npm install animate.css`
- [ ] Install GSAP: `npm install gsap`
- [ ] Install FullCalendar v6 and plugins:
  - [ ] `npm install @fullcalendar/core @fullcalendar/daygrid @fullcalendar/timegrid @fullcalendar/list @fullcalendar/interaction`
- [ ] Install ESLint: `npm install -D eslint @eslint/js`
- [ ] Install Prettier: `npm install -D prettier`
- [ ] Install Commitlint: `npm install -D @commitlint/cli @commitlint/config-conventional`

- [ ] >> `vite.config.js` — configure:
  - [ ] Input: `resources/css/app.css`, `resources/js/app.js`
  - [ ] Input: `resources/js/calendar.js`, `resources/js/splash.js` (additional entry points, loaded on specific pages only)
  - [ ] Tailwind CSS v4 Vite plugin: `import tailwindcss from '@tailwindcss/vite'`
  - [ ] Laravel Vite plugin with refresh on blade changes
  - [ ] Code splitting enabled
  - [ ] Manual chunks: separate `fullcalendar` and `gsap` into their own chunk

- [ ] >> `resources/css/app.css` — import Tailwind CSS v4: `@import "tailwindcss";`
- [ ] >> `resources/js/app.js` — import Alpine.js, import Animate.css, set up Alpine.js global `$animate` magic property
- [ ] >> `.eslintrc.js` — configure ESLint for vanilla JS
- [ ] >> `.prettierrc` — configure Prettier: single quotes, 4-space indent, trailing commas
- [ ] >> `commitlint.config.js` — extend `@commitlint/config-conventional`
- [ ] !! `npm run build` — confirm build succeeds without errors

---

### 1.16 PHPStan / Larastan Configuration

- [ ] >> `phpstan.neon` at project root:
  ```neon
  includes:
      - vendor/larastan/larastan/extension.neon
  parameters:
      paths:
          - app
      level: 6
      checkMissingIterableValueType: false
  ```
- [ ] Run: `./vendor/bin/phpstan analyse` — fix all reported errors before proceeding

---

### 1.17 Laravel Pint Configuration

- [ ] >> `pint.json` at project root:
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
- [ ] Run: `./vendor/bin/pint --test` — confirm no violations (or fix them)

---

### 1.18 Rector Configuration

- [ ] >> `rector.php` at project root:
  ```php
  use Rector\Config\RectorConfig;
  use Rector\Set\ValueObject\LevelSetList;
  return RectorConfig::configure()
      ->withPaths([__DIR__ . '/app', __DIR__ . '/tests'])
      ->withSets([LevelSetList::UP_TO_PHP_83]);
  ```
- [ ] Run: `./vendor/bin/rector process --dry-run` — review suggestions

---

### 1.19 Pre-commit Hooks Setup

- [ ] >> `.pre-commit-config.yaml` — full configuration as specified in `project_overview.md` section 11
- [ ] `pre-commit install` — install git hooks
- [ ] `pre-commit install --hook-type commit-msg` — install commit message linter
- [ ] Test the hooks: `pre-commit run --all-files` — fix any reported issues

---

### 1.20 GitHub Actions CI/CD

- [ ] Create directory: `mkdir -p .github/workflows`
- [ ] >> `.github/workflows/ci.yml`:
  - [ ] Triggers: `push` to `main` and `develop`, all `pull_request` events
  - [ ] Job 1 `lint`: runs Pint check mode, PHPStan, ESLint, Prettier check
  - [ ] Job 2 `test`: sets up PHP 8.3, MySQL service, Redis service; runs `composer install`; copies `.env.ci`; runs `php artisan key:generate`; runs `php artisan migrate`; runs `./vendor/bin/pest --coverage --min=80`
  - [ ] Job 3 `dusk`: sets up Chrome driver; runs Dusk tests
  - [ ] Job 4 `build`: runs `npm ci && npm run build`; fails on any error
  - [ ] Artifacts: upload screenshots on Dusk failure, upload coverage report

- [ ] >> `.env.ci` (for GitHub Actions, committed to repo — no secrets):
  - [ ] `APP_ENV=testing`, `DB_CONNECTION=mysql`, `DB_DATABASE=eventra_testing`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`

---

### 1.21 Model Factories

- [ ] `php artisan make:factory CategoryFactory --model=Category`
- [ ] `php artisan make:factory VenueFactory --model=Venue`
- [ ] `php artisan make:factory EventFactory --model=Event`
- [ ] `php artisan make:factory CommentFactory --model=Comment`
- [ ] `php artisan make:factory ReactionFactory --model=Reaction`
- [ ] `php artisan make:factory EventAttendeeFactory --model=EventAttendee`
- [ ] Define realistic fake data in each factory using Faker
- [ ] `EventFactory` should have states: `pending()`, `approved()`, `denied()`, `cancelled()`, `featured()`
- [ ] `UserFactory` should have states: `banned()`, `restricted()`, `asEventOrganizer()`, `asModerator()`, `asAdmin()`

---

### 1.22 Initial Git Commit

- [ ] Stage all files: `git add .`
- [ ] Make initial commit: `git commit -m "chore: initial project scaffold with Laravel 12, Filament v4, tooling"`
- [ ] Create `develop` branch: `git checkout -b develop`
- [ ] Push to remote (GitHub): `git remote add origin <url> && git push -u origin develop`
- [ ] !! Confirm CI pipeline runs and all jobs pass on GitHub Actions

---

## PHASE 2 — Authentication & User System
> Week 3 · Complete auth flows, user profiles, and admin user management.

### 2.1 Authentication — Registration

- [ ] `php artisan make:controller Auth/RegisterController`
- [ ] >> `routes/auth.php` — define `GET/POST /register` routes
- [ ] Include `routes/auth.php` in `routes/web.php`
- [ ] >> `app/Http/Controllers/Auth/RegisterController.php`
  - [ ] `showRegistrationForm()` — returns `auth.register` view
  - [ ] `register(Request $request)` — validates name, username (unique), email (unique), password (min 8, confirmed); creates User; assigns `member` role; sends email verification; redirects with success message
- [ ] >> `resources/views/auth/register.blade.php`
  - [ ] Form: name, username, email, password, password_confirmation
  - [ ] All fields have validation error display
  - [ ] Submit button with loading animation (Alpine.js `x-loading` state)
  - [ ] Link to login page
  - [ ] Consistent design system styles (no gradients, Heroicons for field icons)
- [ ] Rate limit registration route: `throttle:3,1` (3 per minute)

### 2.2 Authentication — Login

- [ ] `php artisan make:controller Auth/LoginController`
- [ ] >> Login routes in `routes/auth.php`: `GET /login`, `POST /login`
- [ ] >> `app/Http/Controllers/Auth/LoginController.php`
  - [ ] `showLoginForm()` — returns `auth.login` view
  - [ ] `login(Request $request)` — validates email/password; checks if user is banned (return error if so); attempt auth; redirect to intended or dashboard
  - [ ] `logout()` — invalidates session, redirects to home
- [ ] >> `resources/views/auth/login.blade.php`
  - [ ] Form: email, password, remember me checkbox
  - [ ] Validation errors displayed
  - [ ] "Forgot password?" link
  - [ ] Link to register
  - [ ] Submit button with loading state
- [ ] Rate limit login route: `throttle:5,1` (5 per minute)

### 2.3 Authentication — Email Verification

- [ ] Ensure `User` model implements `MustVerifyEmail` contract
- [ ] >> Routes in `routes/auth.php`: `GET /email/verify`, `GET /email/verify/{id}/{hash}`, `POST /email/verification-notification`
- [ ] >> `resources/views/auth/verify-email.blade.php` — informational page telling user to check email, resend button
- [ ] Configure email verification notification to use queued mail via Mailpit
- [ ] Restrict event submission and commenting to verified users only (add `verified` middleware to relevant routes)

### 2.4 Authentication — Password Reset

- [ ] `php artisan make:controller Auth/PasswordResetController`
- [ ] >> Routes in `routes/auth.php`: `GET/POST /forgot-password`, `GET/POST /reset-password/{token}`
- [ ] >> `resources/views/auth/forgot-password.blade.php` — email input form
- [ ] >> `resources/views/auth/reset-password.blade.php` — new password form with token
- [ ] Configure `ResetPassword::createUrlUsing()` to point to the custom reset password route
- [ ] Test that Mailpit receives the reset email

### 2.5 Custom Middleware — Ban & Restriction Checks

- [ ] `php artisan make:middleware EnsureUserIsNotBanned`
  - [ ] Check `auth()->user()->isBanned()` → if true, logout and redirect to login with "Your account has been banned" error
- [ ] `php artisan make:middleware EnsureUserIsNotRestricted`
  - [ ] Check `auth()->user()->isRestricted()` → stores `restricted` flag in session; used by event submission and comment routes
- [ ] Register both middleware in `bootstrap/app.php` (Laravel 12 style) with aliases `not.banned` and `not.restricted`
- [ ] Apply `not.banned` to all authenticated routes globally (in middleware group)
- [ ] Apply `not.restricted` only to event submission and comment creation routes

### 2.6 User Profile — Public Profile Page

- [ ] `php artisan make:controller ProfileController`
- [ ] >> `GET /users/{username}` route — public user profile
- [ ] >> `app/Http/Controllers/ProfileController.php`
  - [ ] `show(string $username)` — find user by username, eager load submitted events (approved only), registered events, comment count
  - [ ] Return `profile.show` view
- [ ] >> `resources/views/profile/show.blade.php`
  - [ ] Avatar display, username, name, bio
  - [ ] Stats row: events submitted count, events attended count, comments count, member since date
  - [ ] Tab navigation: "Events" tab, "Attended" tab
  - [ ] Events tab: paginated grid of user's approved events
  - [ ] Attended tab: paginated list of events they registered for
  - [ ] Consistent design, Heroicons only, no emojis

### 2.7 User Profile — Edit Profile Page

- [ ] >> `GET /profile/edit` route (authenticated)
- [ ] >> `POST /profile/update` route (authenticated)
- [ ] >> `app/Http/Controllers/ProfileController.php`
  - [ ] `edit()` — returns `profile.edit` view with current user data
  - [ ] `update(Request $request)` — validates and updates name, username (unique excluding self), bio
  - [ ] `updateAvatar(Request $request)` — validates image (max 2MB, mimes: jpg/png/webp), stores via Spatie Media Library, clears old avatar
  - [ ] `updatePassword(Request $request)` — validates current_password, new_password (min 8, confirmed), updates password
  - [ ] `updateEmail(Request $request)` — validates new email (unique), updates email, resets email_verified_at, sends new verification email
- [ ] >> `resources/views/profile/edit.blade.php`
  - [ ] Sectioned form: General Info, Avatar Upload, Change Password, Change Email
  - [ ] Avatar upload with preview (Alpine.js image preview before submit)
  - [ ] Each section has its own save button with success/error feedback
  - [ ] Password strength indicator (Alpine.js)

### 2.8 Notification System Setup

- [ ] `php artisan make:notification EventApprovedNotification`
- [ ] `php artisan make:notification EventDeniedNotification`
- [ ] `php artisan make:notification NewCommentNotification`
- [ ] `php artisan make:notification CommentReplyNotification`
- [ ] `php artisan make:notification EventReminderNotification`
- [ ] `php artisan make:notification UserBannedNotification`
- [ ] `php artisan make:notification SystemAnnouncementNotification`
- [ ] Each notification must:
  - [ ] Implement `ShouldQueue` (queued delivery)
  - [ ] Implement `via()` returning `['mail', 'database']`
  - [ ] Implement `toMail()` with proper Mailable content
  - [ ] Implement `toArray()` with structured data for database storage
- [ ] >> `resources/views/emails/` — create Blade email templates for each notification type using Laravel's email component system
- [ ] Test each email via Mailpit: trigger each notification type and verify receipt

### 2.9 Notification Bell — Livewire Component

- [ ] `php artisan make:livewire NotificationBell`
- [ ] >> `app/Livewire/NotificationBell.php`
  - [ ] Property: `$notifications` — unread notifications collection
  - [ ] Property: `$unreadCount`
  - [ ] Method: `markAsRead(string $id)` — marks single notification read
  - [ ] Method: `markAllAsRead()` — marks all read
  - [ ] Polling: `#[Poll('30s')]` to refresh unread count every 30 seconds
- [ ] >> `resources/views/livewire/notification-bell.blade.php`
  - [ ] Bell icon with unread badge count
  - [ ] Dropdown panel listing notifications
  - [ ] Each notification shows icon (type-specific Heroicon), message, time ago
  - [ ] "Mark all read" button
  - [ ] Empty state illustration when no notifications
  - [ ] Smooth dropdown animation (Alpine.js `x-transition`)

### 2.10 Admin — User Management Resource (Filament)

- [ ] `php artisan make:filament-resource User --generate`
- [ ] >> `app/Filament/Resources/UserResource.php`
  - [ ] Table columns: avatar, name, username, email, role badge, status badge, email_verified_at, created_at
  - [ ] Table filters: filter by role, filter by status, filter by email verification
  - [ ] Table search: by name, username, email
  - [ ] Table actions:
    - [ ] View — slide-over showing full user profile, submitted events, comment count
    - [ ] Edit — edit user details, reassign roles
    - [ ] Ban — custom action; prompts confirmation; sets status=banned; dispatches UserBanned event; logs activity
    - [ ] Unban — custom action; sets status=active
    - [ ] Restrict — custom action; sets status=restricted
    - [ ] Unrestrict — custom action; sets status=active
    - [ ] Impersonate — custom action; only for super_admin; uses lab404 impersonate
    - [ ] Delete — soft delete
  - [ ] Table bulk actions: ban selected, restrict selected, delete selected, assign role to selected
  - [ ] Form fields: name, username, email, bio, status select, role select (multi), password (nullable for updates)
  - [ ] Relation manager: submitted events (EventResource)
  - [ ] Stats widget at top: total users by status (active/restricted/banned)
- [ ] Protect actions with proper Shield permissions
- [ ] !! Test ban action: ban a user, confirm they cannot log in

### 2.11 Admin — Impersonation Setup

- [ ] >> `app/Models/User.php` — add `Impersonate` trait from lab404
- [ ] Publish impersonate config: `php artisan vendor:publish --provider="Lab404\Impersonate\ImpersonateServiceProvider"`
- [ ] Add impersonation routes in `routes/web.php`
- [ ] Add "Stop Impersonating" banner to the public frontend layout (visible only when impersonating)
- [ ] Restrict impersonation: only `super_admin` can impersonate; cannot impersonate other admins

---

## PHASE 3 — Event System
> Weeks 4–5 · The core domain: event submission, browsing, approval workflow, admin management.

### 3.1 Event Submission — Multi-step Form

- [ ] `php artisan make:livewire EventSubmissionWizard`
- [ ] >> `app/Livewire/EventSubmissionWizard.php`
  - [ ] State: `$currentStep` (1–4), `$title`, `$category_id`, `$description`, `$start_datetime`, `$end_datetime`, `$venue_id`, `$max_attendees`, `$banner`, `$notes`
  - [ ] Method: `nextStep()` — validates current step fields, increments step
  - [ ] Method: `previousStep()` — decrements step
  - [ ] Method: `submit()` — final validation, passes to EventService::submit(), redirects to dashboard
  - [ ] Step 1 validation: title (required, min 5, max 255), category_id (required, exists), description (required, min 50)
  - [ ] Step 2 validation: start_datetime (required, after: now), end_datetime (required, after: start_datetime), venue_id (required, exists). After venue_id and datetimes are set, call `VenueConflictService::hasConflict()` and add warning if conflict found (warning, not hard block — admin sees conflicts and can still approve)
  - [ ] Step 3 validation: max_attendees (nullable, integer, min 1), banner (nullable, image, max 10240, mimes: jpg/png/webp)
  - [ ] Step 4: review screen showing all entered data, no fields — just a confirm button
  - [ ] Conflict Warning UI: prominent warning card if venue is booked during the requested time — shows conflicting event title and time
- [ ] >> `resources/views/livewire/event-submission-wizard.blade.php`
  - [ ] Step progress indicator at top (4 steps, animated active state)
  - [ ] Smooth step transition animation (Alpine.js slide or fade)
  - [ ] Each step in its own `<div>` with `x-show` and `x-transition`
  - [ ] Step 1: title input, category select (with color badge preview), rich description textarea
  - [ ] Step 2: datetime pickers, venue selector (shows capacity), conflict warning panel (if applicable)
  - [ ] Step 3: max attendees input, banner image uploader with preview
  - [ ] Step 4: review cards showing all data before final submission
  - [ ] Navigation buttons: "Back" and "Next" / "Submit"
  - [ ] Submit button: disabled + spinner during Livewire processing

- [ ] >> `GET /events/create` route — requires auth, verified, not.banned, not.restricted middleware
- [ ] >> `app/Http/Controllers/EventController.php` — `create()` method renders the wizard view

### 3.2 Event Listing Page

- [ ] >> `GET /events` route → `EventController::index()`
- [ ] >> `app/Http/Controllers/EventController.php` — `index()` method:
  - [ ] Query: `Event::approved()->with(['user', 'category', 'venue'])`
  - [ ] Apply filters: category (via `?category=slug`), venue (via `?venue=id`), date range (`?from=`, `?to=`), search (`?q=`)
  - [ ] Apply sort: newest (default), oldest, most-liked, upcoming
  - [ ] Cursor paginate: `->cursorPaginate(15)`
  - [ ] Featured events: separate query `Event::approved()->featured()->take(3)->get()` — shown at top
  - [ ] Cache categories and venues list in Redis (5-min TTL) for filter dropdowns

- [ ] >> `resources/views/events/index.blade.php`
  - [ ] Featured events section at top (horizontal scroll cards on mobile, 3-column grid on desktop)
  - [ ] Filter bar: category buttons, venue select, date range pickers, sort select, search input
  - [ ] Active filter chips (shows applied filters with X to remove each)
  - [ ] Event card grid: 1-col mobile, 2-col md, 3-col lg
  - [ ] Event card component: banner image, category badge, title, organizer avatar+name, date/time, venue, like count, comment count
  - [ ] Empty state: Heroicon illustration + "No events found" message with clear filters button
  - [ ] Cursor pagination links at bottom
  - [ ] Page transitions: GSAP stagger fade-in on card load

### 3.3 Event Detail Page

- [ ] >> `GET /events/{slug}` route → `EventController::show()`
- [ ] >> `app/Http/Controllers/EventController.php` — `show(string $slug)` method:
  - [ ] Find event by slug, eager load: user, category, venue, attendees (count), reactions (counts)
  - [ ] 404 if not found, 403 if denied and current user is not owner or admin
  - [ ] Increment a view counter (Redis incr for performance, flush to DB via scheduled command)
- [ ] >> `resources/views/events/show.blade.php`
  - [ ] Hero section: banner image (full-width), event title overlay
  - [ ] Metadata row: date/time, venue, category badge, organizer link, status badge
  - [ ] Description: rendered with nl2br or Markdown
  - [ ] Action row: Register/Unregister button, Like/Dislike (Livewire), Share button (copy-to-clipboard), Report button
  - [ ] Attendees section: avatar stack + "X people registered"
  - [ ] Comment section: Livewire component `CommentSection`

### 3.4 Reaction System — Livewire Component

- [ ] `php artisan make:livewire ReactionButton`
- [ ] >> `app/Livewire/ReactionButton.php`
  - [ ] Properties: `$reactableType`, `$reactableId`, `$likeCount`, `$dislikeCount`, `$userReaction` (null/'like'/'dislike')
  - [ ] Method: `react(string $type)` — if user has same reaction, remove it (toggle off); if different reaction, switch; if no reaction, add. Uses `updateOrCreate` on Reaction model. Rate limited.
  - [ ] Mount: load current counts and user's existing reaction
- [ ] >> `resources/views/livewire/reaction-button.blade.php`
  - [ ] Like button with ThumbUpIcon, count badge
  - [ ] Dislike button with ThumbDownIcon, count badge
  - [ ] Active state styling on user's current reaction
  - [ ] Animated count change (Alpine.js key-based re-render animation)
  - [ ] Guest: redirect to login when clicking

### 3.5 Event Attendee Registration — Livewire Component

- [ ] `php artisan make:livewire AttendeeToggle`
- [ ] >> `app/Livewire/AttendeeToggle.php`
  - [ ] Properties: `$event`, `$isRegistered`, `$attendeeCount`, `$isFull`
  - [ ] Method: `toggleRegistration()` — creates or deletes EventAttendee record; handles max_attendees check; sends registration confirmation notification
- [ ] >> `resources/views/livewire/attendee-toggle.blade.php`
  - [ ] Register button when not registered
  - [ ] Unregister button when registered (with confirmation prompt via Alpine.js)
  - [ ] "Event Full" state when at capacity
  - [ ] Registration count display

### 3.6 Comment Section — Livewire Component

- [ ] `php artisan make:livewire CommentSection`
- [ ] >> `app/Livewire/CommentSection.php`
  - [ ] Properties: `$event`, `$comments`, `$body`, `$replyingTo` (nullable comment id), `$page`
  - [ ] Method: `postComment()` — validates body (required, min 3, max 2000); calls CommentService::post(); resets body; dispatches notification
  - [ ] Method: `postReply(int $parentId)` — validates body; calls CommentService::reply()
  - [ ] Method: `loadMore()` — increments `$page`, loads next page of comments
  - [ ] Method: `deleteComment(int $id)` — checks policy, soft deletes
  - [ ] Method: `editComment(int $id)` — sets edit mode, loads comment body into input
  - [ ] Method: `updateComment(int $id)` — validates, saves, exits edit mode
  - [ ] Comments paginated: 10 per load
- [ ] >> `resources/views/livewire/comment-section.blade.php`
  - [ ] Comment count heading
  - [ ] Top-level comment form (authenticated users only; guest sees "Login to comment" prompt)
  - [ ] Comment list: avatar, username, timestamp, body, reaction buttons, reply button, edit/delete (own comments)
  - [ ] Nested replies displayed indented under parent (one level)
  - [ ] Reply form appears inline below the parent comment (Alpine.js `x-show`)
  - [ ] "Load More Comments" button (not pagination links)
  - [ ] New comment fades in from bottom using Alpine.js transition
  - [ ] Edit mode: textarea replaces text, save/cancel buttons

### 3.7 Event Approval / Denial Workflow — Admin

- [ ] >> `app/Filament/Resources/EventResource.php`
  - [ ] Table columns: title (link), organizer (user), category badge, venue, start_datetime, status badge (color-coded), is_featured toggle, created_at
  - [ ] Table filters: status, category, venue, date range, organizer
  - [ ] Table search: title, organizer name
  - [ ] Row actions:
    - [ ] View — detailed slide-over with full event info (description, venue, dates, organizer, conflict check result)
    - [ ] Approve — `Action::make('approve')`: confirmation modal, calls `EventService::approve()`, shows success notification, sends email to organizer
    - [ ] Deny — `Action::make('deny')`: modal with required `denial_reason` textarea, calls `EventService::deny()`, sends email to organizer
    - [ ] Edit — full form with all event fields editable by admin
    - [ ] Feature/Unfeature — toggles `is_featured`
    - [ ] Cancel — sets status=cancelled
    - [ ] Force delete / Restore (for soft-deleted events)
  - [ ] Bulk actions: Approve Selected, Deny Selected (modal for bulk denial reason), Delete Selected
  - [ ] Form fields: all event fields including status override, denial_reason, is_featured, approved_by display
  - [ ] Relation managers: Comments (list all comments on the event), Attendees (list registered users)
  - [ ] Timeline infolist panel showing status history via activity log
- [ ] Protect Approve/Deny actions with `ApproveEvent`/`DenyEvent` permissions (Shield)

### 3.8 Event Route Map — Complete Route Definitions

- [ ] >> `routes/web.php` — define all public frontend routes:
  ```
  GET  /                     → HomeController::index()     [name: home]
  GET  /events               → EventController::index()    [name: events.index]
  GET  /events/create        → EventController::create()   [auth, verified, not.banned, not.restricted]
  POST /events               → EventController::store()    [auth, verified, not.banned, not.restricted]
  GET  /events/{slug}        → EventController::show()     [name: events.show]
  GET  /events/{slug}/edit   → EventController::edit()     [auth, owner or admin]
  PUT  /events/{slug}        → EventController::update()   [auth, owner or admin]
  DELETE /events/{slug}      → EventController::destroy()  [auth, owner or admin]
  GET  /calendar             → CalendarController::index() [name: calendar]
  GET  /calendar/events      → CalendarController::events() [JSON endpoint for FullCalendar]
  GET  /dashboard            → DashboardController::index() [auth, verified]
  GET  /profile/edit         → ProfileController::edit()   [auth]
  POST /profile/update       → ProfileController::update() [auth]
  POST /profile/avatar       → ProfileController::updateAvatar() [auth]
  POST /profile/password     → ProfileController::updatePassword() [auth]
  POST /profile/email        → ProfileController::updateEmail() [auth]
  GET  /users/{username}     → ProfileController::show()   [name: profile.show]
  POST /reactions            → ReactionController::store() [auth, not.banned, throttle:30,1]
  POST /events/{slug}/report → EventController::report()   [auth]
  ```
- [ ] !! `php artisan route:list` — verify all routes are registered correctly

---

## PHASE 4 — Interaction & Forum Features
> Week 6 · Comments, reactions, notifications, and attendee system fully wired.

### 4.1 Home Page

- [ ] `php artisan make:controller HomeController`
- [ ] >> `app/Http/Controllers/HomeController.php`
  - [ ] `index()` — fetches featured events (3), upcoming approved events (6), total stats (events count, users count, categories)
  - [ ] Returns `home` view
- [ ] >> `resources/views/home.blade.php`
  - [ ] Splash/hero section: Eventra logo, tagline, CTA buttons (Browse Events, Submit Event)
  - [ ] Featured events horizontal scroll section
  - [ ] Upcoming events grid section
  - [ ] Stats bar: X Events Hosted, X Users, X Venues
  - [ ] Categories grid: click to filter events by category

### 4.2 User Dashboard

- [ ] `php artisan make:controller DashboardController`
- [ ] >> `app/Http/Controllers/DashboardController.php`
  - [ ] `index()` — fetches: user's pending events, upcoming registered events, recent notifications (5), counts
  - [ ] Returns `dashboard` view
- [ ] >> `resources/views/dashboard.blade.php`
  - [ ] Greeting with user's name and avatar
  - [ ] Summary cards: pending events (count), approved events, attended events, unread notifications
  - [ ] Quick actions: "Submit Event" button, "Browse Events" button, "View Calendar" button
  - [ ] "My Pending Events" table: shows title, submitted date, status badge, action links
  - [ ] "Upcoming Events I'm Attending" list: shows event title, date, venue
  - [ ] "Recent Activity" feed (from activity log scoped to the user)

### 4.3 Scheduled Commands

- [ ] >> `app/Console/Commands/SendEventReminders.php`
  - [ ] Runs daily at 8:00 AM
  - [ ] Queries EventAttendees for events starting in the next 24 hours
  - [ ] Dispatches `EventReminderNotification` to each attendee (queued)
- [ ] >> `app/Console/Commands/CleanupExpiredEvents.php`
  - [ ] Runs weekly
  - [ ] Soft-deletes or marks as expired events whose `end_datetime` is > 30 days in the past and have no status change pending
- [ ] Register both commands in `routes/console.php` with `Schedule`

### 4.4 Rate Limiting — Apply All Throttle Middleware

- [ ] Login route: `throttle:5,1`
- [ ] Registration route: `throttle:3,1`
- [ ] Event submission: `throttle:3,60` (3 per hour)
- [ ] Comment posting: `throttle:10,1` (10 per minute)
- [ ] Reaction toggling: `throttle:30,1` (30 per minute)
- [ ] Password reset request: `throttle:3,1`
- [ ] Email resend verification: `throttle:2,1`
- [ ] Define named rate limiters in `AppServiceProvider::boot()` using `RateLimiter::for()`

### 4.5 Admin — Comment Management Resource (Filament)

- [ ] `php artisan make:filament-resource Comment --generate`
- [ ] >> `app/Filament/Resources/CommentResource.php`
  - [ ] Table columns: body (truncated), event (link), user (avatar + name), is_hidden badge, created_at
  - [ ] Table filters: is_hidden, event, user, date range
  - [ ] Table search: body content, user name, event title
  - [ ] Row actions: View (read-only infolist), Hide/Unhide (toggle), Delete (soft), View in Context (link to event page)
  - [ ] Bulk actions: Hide Selected, Delete Selected
  - [ ] Form: read-only event and user, editable body field, is_hidden toggle
- [ ] Protect with `ModerateComment` permission

---

## PHASE 5 — Calendar & Dashboards
> Week 7 · FullCalendar integration, admin widgets, and activity log.

### 5.1 Calendar Page Setup

- [ ] `php artisan make:controller CalendarController`
- [ ] >> `app/Http/Controllers/CalendarController.php`
  - [ ] `index()` — returns the calendar view with categories list (for legend)
  - [ ] `events(Request $request)` — JSON endpoint for FullCalendar: fetches approved events within `?start=` and `?end=` range, returns RFC 5545 compatible JSON array with id, title, start, end, color (from category), url
  - [ ] If authenticated: also include the user's own pending events (greyed out color)

- [ ] >> `resources/views/calendar/index.blade.php`
  - [ ] Full-height calendar container `<div id="calendar">`
  - [ ] View toggle: Month | Week | Day | List (Agenda)
  - [ ] Category legend: colored dots + category names
  - [ ] Mobile: defaults to List view automatically
  - [ ] Click on event: opens a Blade partial modal (Alpine.js) with event summary card and "View Full Event" link

- [ ] >> `resources/js/calendar.js`
  - [ ] Import FullCalendar core + dayGrid + timeGrid + list + interaction plugins
  - [ ] Configure `events` URL to `/calendar/events`
  - [ ] Set `eventClick` handler to open the Alpine.js modal and populate event data
  - [ ] Set `windowResize` handler to switch to list view on screen width < 768px
  - [ ] Set default color palette matching category colors
  - [ ] Style the calendar container to fill available height with `calc(100vh - nav height)`

### 5.2 Admin Dashboard — Filament v4 Page

- [ ] >> `app/Filament/Pages/Dashboard.php`
  - [ ] Extend Filament's Dashboard page
  - [ ] Register widgets in correct order with column widths

- [ ] >> `app/Filament/Widgets/StatsOverviewWidget.php`
  - [ ] Stats: Total Users (trend ↑/↓ vs last month), Total Events, Pending Events (action-required), Approved Events, Total Comments, Active Venues
  - [ ] Use Filament's `StatsOverviewWidget` with colored icons (Heroicons)
  - [ ] Color: pending events stat colored warning; approved stat colored success

- [ ] >> `app/Filament/Widgets/LatestPendingEventsWidget.php`
  - [ ] Table of the 10 most recent pending events
  - [ ] Columns: title, organizer, venue, start_datetime, submitted
  - [ ] Row actions: quick Approve, quick Deny (inline on table)
  - [ ] Link: "View All Pending" → EventResource filtered by pending

- [ ] >> `app/Filament/Widgets/UserRegistrationsWidget.php`
  - [ ] Table of the 10 most recently registered users
  - [ ] Columns: avatar, name, email, role, registered at
  - [ ] Link: "View All Users" → UserResource

- [ ] >> `app/Filament/Widgets/EventTrendChartWidget.php`
  - [ ] Line chart (Filament v4 chart widget): events submitted per month for the past 6 months
  - [ ] Three datasets: total submissions, approvals, denials
  - [ ] Colors: primary (submissions), success (approvals), danger (denials)
  - [ ] `->deferLoading()` — loads asynchronously

### 5.3 Admin — Activity Log Resource (Filament)

- [ ] `php artisan make:filament-resource ActivityLog --generate`
- [ ] >> `app/Filament/Resources/ActivityLogResource.php`
  - [ ] Read-only resource (no create, edit, delete)
  - [ ] Table columns: log_name badge, description, causer (avatar+name link), subject type+id, created_at (human diff + full on hover)
  - [ ] Table filters: log_name, causer (user search), subject_type, date range
  - [ ] Table search: description
  - [ ] View action: slide-over showing full `properties` JSON formatted
  - [ ] Sort by: newest first (default)
  - [ ] Protected by admin/super_admin role

---

## PHASE 6 — Admin Advanced Features
> Week 8 · Database manager, reports, settings, backups, Telescope.

### 6.1 Database Management Page (Filament)

- [ ] `php artisan make:filament-page DatabaseManager`
- [ ] >> `app/Filament/Pages/DatabaseManager.php`
  - [ ] Protected by `AccessDatabaseManager` permission
  - [ ] Section 1: Connection status card (green/red indicator, database name, host, version)
  - [ ] Section 2: Table list table — table name, row count, size on disk, index count. Refreshes via Livewire action
  - [ ] Section 3: Migration status table — migration filename, status (run/pending), ran_at
  - [ ] Section 4: Artisan Commands panel — buttons for: `cache:clear`, `config:clear`, `view:clear`, `route:clear`, `queue:restart`, `migrate` (with strong confirmation modal for migrate). Each button shows a loading spinner. Output shown in a log panel after running.
  - [ ] Section 5: Backup panel — "Run Backup Now" button (dispatches Spatie backup job), "View Backups" list showing backup files with download links
  - [ ] Section 6: Read-only SQL query panel — textarea for SELECT queries only. Submit button runs query (validates first word is SELECT, else rejects). Results shown in a table. Limited to 100 rows.
  - [ ] !! Hard-block any non-SELECT queries at the controller/page level

### 6.2 Reports Page (Filament)

- [ ] `php artisan make:filament-page Reports`
- [ ] >> `app/Filament/Pages/Reports.php`
  - [ ] Protected by `ExportReports` permission
  - [ ] Filter panel: date range, category, status
  - [ ] Report 1: Events Summary — events per category, per status, per venue (pie/bar charts)
  - [ ] Report 2: User Activity — new registrations per month, most active organizers, top commenters
  - [ ] Report 3: Venue Usage — events per venue, conflict rate
  - [ ] Export buttons: CSV export for each report section (queued job, file emailed or downloadable link)
  - [ ] Use Filament v4's built-in chart widgets for visual reports

### 6.3 Settings Page (Filament)

- [ ] `php artisan make:filament-page Settings`
- [ ] >> `app/Filament/Pages/Settings.php`
  - [ ] Protected by `ManageSettings` permission
  - [ ] Uses a settings storage approach: store settings in `config` table or JSON file (use `spatie/laravel-settings` or a simple `settings` DB table)
  - [ ] Fields:
    - [ ] System Name (text)
    - [ ] Contact Email (email)
    - [ ] Allow Event Submissions (toggle) — if off, submission form shows "Submissions are currently closed"
    - [ ] Require Email Verification (toggle)
    - [ ] Max Event Duration in Hours (number)
    - [ ] Maintenance Mode (toggle) — calls `php artisan down`/`up` via Artisan facade
    - [ ] Mail Driver Display (read-only — shows current `MAIL_MAILER` from env)
  - [ ] Save action with success notification

### 6.4 Telescope Integration (Dev Only)

- [ ] >> `app/Providers/TelescopeServiceProvider.php` — confirm Telescope is only enabled when `TELESCOPE_ENABLED=true`
- [ ] Add Telescope to `app.php` providers conditionally
- [ ] Restrict Telescope dashboard to `super_admin` users via `TelescopeServiceProvider::gate()`
- [ ] Verify Telescope dashboard loads at `/telescope`
- [ ] Telescope should track: requests, exceptions, queries (with slow query highlighting), jobs, mail, notifications, cache hits/misses

### 6.5 Spatie Backup Configuration

- [ ] >> `config/backup.php` — configure:
  - [ ] Backup name: `Eventra`
  - [ ] Include MySQL database
  - [ ] Include `storage/app` directory
  - [ ] Destination: local disk (`storage/app/backups/`)
  - [ ] Cleanup strategy: keep last 7 daily backups, last 4 weekly, last 3 monthly
  - [ ] Notifications: email notification to admin on backup failure
- [ ] Schedule backup in `routes/console.php`: `->dailyAt('02:00')`
- [ ] Test backup: `php artisan backup:run`

---

## PHASE 7 — Design Polish, Animations & Responsiveness
> Week 9 · Visual refinement, motion design, error pages, and full responsive pass.

### 7.1 App Layout — Main Blade Layout

- [ ] >> `resources/views/components/app-layout.blade.php`
  - [ ] `<head>`: charset, viewport, title slot, Vite assets (`@vite`), Livewire styles (`@livewireStyles`)
  - [ ] Navigation component (`<x-navigation>`)
  - [ ] Main content slot with page transition wrapper div
  - [ ] Footer component (`<x-footer>`)
  - [ ] `@livewireScripts` and Vite scripts before `</body>`
  - [ ] GSAP splash intro script injected on first-visit pages
  - [ ] Alpine.js global store: `Alpine.store('ui', { sidebarOpen: false, theme: 'light' })`

### 7.2 Navigation Component

- [ ] >> `resources/views/components/navigation.blade.php`
  - [ ] Logo (SVG, left-aligned)
  - [ ] Desktop nav links: Home, Events, Calendar, (if auth: Dashboard, Submit Event)
  - [ ] Desktop right: notification bell (Livewire), avatar dropdown (Profile, Settings, Logout)
  - [ ] Mobile: hamburger button (Heroicon `Bars3Icon`)
  - [ ] Mobile drawer: slides in from left (Alpine.js `x-transition:enter="transform transition-transform duration-300" x-transition:enter-start="-translate-x-full"`)
  - [ ] Active link highlighting: bold, primary color underline
  - [ ] Admin badge/link: "Admin Panel" link visible only to users with admin/super_admin role
  - [ ] Sticky navigation on scroll with shadow appearance transition

### 7.3 Footer Component

- [ ] >> `resources/views/components/footer.blade.php`
  - [ ] Logo + tagline
  - [ ] Links: About, Events, Calendar, Contact
  - [ ] System version display
  - [ ] Copyright notice with GPL-3.0 license mention
  - [ ] No gradient backgrounds — flat slate color

### 7.4 GSAP Splash Intro

- [ ] >> `resources/js/splash.js`
  - [ ] Check `sessionStorage.getItem('splash_shown')` — if true, skip animation entirely
  - [ ] Create a full-screen overlay div (fixed, z-50, white background)
  - [ ] Animate in: Eventra logo scale from 0.8 to 1.0 with opacity 0→1 (0.6s)
  - [ ] Animate in: tagline text character by character using GSAP `stagger` (0.03s per char)
  - [ ] After animations complete (total ~1.8s): GSAP timeline out — overlay fades and slides up (0.4s)
  - [ ] Remove overlay from DOM after exit animation
  - [ ] `sessionStorage.setItem('splash_shown', 'true')` to prevent repeat on same session
  - [ ] Respect `prefers-reduced-motion`: if true, skip all animations and just remove overlay immediately
- [ ] Import and call splash in `app.js` only on pages with the `data-splash="true"` attribute on `<body>` (home page only)

### 7.5 Page Transition System

- [ ] >> `resources/js/app.js` — implement View Transitions API:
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
- [ ] >> `resources/css/app.css` — define view transition animations:
  ```css
  ::view-transition-old(root) { animation: fade-out 0.2s ease; }
  ::view-transition-new(root) { animation: fade-in 0.2s ease; }
  @keyframes fade-out { from { opacity: 1; } to { opacity: 0; } }
  @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
  ```
- [ ] Add `@prefers-reduced-motion` media query to disable view transitions when requested

### 7.6 Interaction Animations

- [ ] >> `resources/css/app.css` — define reusable animation classes:
  - [ ] `.btn-press`: `transition: transform 100ms; active:scale-95`
  - [ ] `.card-hover`: `transition: box-shadow 200ms, transform 200ms; hover:shadow-lg hover:-translate-y-0.5`
  - [ ] `.fade-in-up`: `animation: fade-in-up 0.3s ease both`
  - [ ] `.skeleton`: pulsing shimmer class
- [ ] Apply `.btn-press` to ALL button elements across all Blade templates
- [ ] Apply `.card-hover` to all event cards
- [ ] Reaction animation: Alpine.js — on click, add `.scale-125` class, remove after 200ms
- [ ] Comment appear: new comment added to DOM gets `x-transition:enter` fade-in-up
- [ ] Toast notifications: defined in Alpine.js global store, appear from top-right with slide-down animation
- [ ] Form validation error animation: shake animation on invalid submit attempt (Animate.css `animate__shakeX`)
- [ ] Modal open: backdrop fades in, modal slides up (Alpine.js `x-transition`)
- [ ] Dropdown open: `x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95"`

### 7.7 Skeleton Loaders

- [ ] Create `resources/views/components/skeleton/event-card.blade.php` — skeleton version of event card
- [ ] Create `resources/views/components/skeleton/comment.blade.php` — skeleton comment row
- [ ] Create `resources/views/components/skeleton/stats.blade.php` — skeleton stats card
- [ ] Use skeleton components in Livewire components while `wire:loading` is active:
  ```html
  <div wire:loading.class.remove="hidden" class="hidden">
    <x-skeleton.event-card />
  </div>
  ```

### 7.8 Custom Error Pages

- [ ] >> `resources/views/errors/400.blade.php`
- [ ] >> `resources/views/errors/401.blade.php`
- [ ] >> `resources/views/errors/403.blade.php`
- [ ] >> `resources/views/errors/404.blade.php`
- [ ] >> `resources/views/errors/419.blade.php`
- [ ] >> `resources/views/errors/429.blade.php`
- [ ] >> `resources/views/errors/500.blade.php`
- [ ] >> `resources/views/errors/503.blade.php`

- [ ] Each error page must:
  - [ ] Extend `app-layout` (or a minimal layout for server errors)
  - [ ] Show Eventra logo
  - [ ] Show appropriate Heroicon (not an emoji):
    - 400: `ExclamationCircleIcon`
    - 401: `LockClosedIcon`
    - 403: `ShieldExclamationIcon`
    - 404: `MagnifyingGlassIcon`
    - 419: `ClockIcon`
    - 429: `BoltIcon`
    - 500: `ExclamationTriangleIcon`
    - 503: `WrenchScrewdriverIcon`
  - [ ] Show HTTP status code in large, muted text
  - [ ] Short human-readable explanation (1–2 sentences, no technical jargon)
  - [ ] "Back to Home" button (Heroicon `HomeIcon`)
  - [ ] No stack traces (handled by `APP_DEBUG=false` in production)
  - [ ] Entrance animation: icon fades in, text slides up (CSS animation, no JS dependency)

- [ ] !! Test each error page:
  - [ ] 404: Visit a non-existent URL → verify custom 404 appears
  - [ ] 403: Visit a protected route without permission → verify custom 403 appears
  - [ ] 500: Temporarily throw an exception in a route → verify custom 500 appears (with `APP_DEBUG=false`)
  - [ ] 419: Submit a form with expired CSRF token → verify custom 419 appears

### 7.9 Responsive Design Pass — Complete Review

- [ ] Review every page at these breakpoints: 375px (iPhone SE), 768px (iPad), 1024px (laptop), 1440px (desktop)
- [ ] Navigation: hamburger at < 768px, top-nav at 768px–1023px, full sidebar variant at 1024px+
- [ ] Home page: single column mobile → two column md → three column lg
- [ ] Event listing: 1-col → 2-col → 3-col. Filter bar collapses to accordion on mobile
- [ ] Event detail: single column (banner full-width) on mobile, sidebar layout on lg+
- [ ] Calendar: `listWeek` view on mobile, `dayGridMonth` on desktop. Fullcalendar `handleWindowResize: true`
- [ ] Dashboard: 2-col card grid on sm+, 4-col on lg+
- [ ] Profile page: stacked on mobile, two-column (avatar left, content right) on md+
- [ ] Multi-step form: full-width on mobile, max-w-2xl centered on lg+
- [ ] Admin panel: Filament v4 is responsive by default — verify sidebar collapse on mobile
- [ ] Tables in admin: confirm `->toggleable()` columns hide non-essential columns on small screens
- [ ] Modals: full-screen on mobile (`max-w-full`), centered fixed-width on md+
- [ ] All touch targets: minimum 44×44px per WCAG 2.5.5
- [ ] !! No horizontal scroll on any page at any of the 4 tested breakpoints

### 7.10 Pagination Components

- [ ] >> `resources/views/components/pagination.blade.php` — custom pagination component:
  - [ ] "Previous" button with `ChevronLeftIcon`
  - [ ] Page number buttons (show 3 pages around current, with ellipsis)
  - [ ] "Next" button with `ChevronRightIcon`
  - [ ] Currently active page: primary color background, white text
  - [ ] Disabled state for first/last page buttons
  - [ ] Results summary text: "Showing X–Y of Z results"
- [ ] Publish pagination views and replace with custom component: `php artisan vendor:publish --tag=laravel-pagination`
- [ ] Reference custom component in `AppServiceProvider::boot()`: `Paginator::defaultView('components.pagination')`

---

## PHASE 8 — Testing & QA
> Week 10 · Write all tests, run full audits.

> See `test_checklist.md` for the full test specification.

### 8.1 Run Full Test Suite

- [ ] Run all Pest tests: `./vendor/bin/pest --coverage --min=80`
- [ ] Run Dusk browser tests: `php artisan dusk`
- [ ] Fix all failing tests before moving to Phase 9

### 8.2 Accessibility Audit

- [ ] All images have meaningful `alt` attributes
- [ ] All form inputs have `<label>` elements linked via `for`/`id`
- [ ] All interactive elements are keyboard-navigable (Tab, Enter, Escape)
- [ ] Color contrast: all text meets WCAG 2.1 AA (4.5:1 ratio for normal text, 3:1 for large)
- [ ] Focus rings are visible on all interactive elements (never `outline: none` without replacement)
- [ ] ARIA roles and labels added to Livewire dynamic components
- [ ] Screen reader test: navigate the event listing and event detail with VoiceOver/NVDA

### 8.3 Performance Audit (Lighthouse)

- [ ] Run Lighthouse on: Home, Events Index, Event Detail, Calendar
- [ ] Target: Performance score ≥ 90, Accessibility ≥ 95, Best Practices ≥ 90, SEO ≥ 90
- [ ] Optimize any images failing Core Web Vitals (LCP > 2.5s)
- [ ] Verify no render-blocking resources
- [ ] Confirm all Vite-built JS/CSS is minified and compressed (gzip/brotli)

### 8.4 Security Review

- [ ] Run `php artisan route:list` — verify no unexpected public routes
- [ ] Verify all admin routes require `auth` + Shield policy
- [ ] Verify CSRF token present on all POST forms
- [ ] Test XSS: input `<script>alert(1)</script>` in comment body → verify it's escaped in output
- [ ] Test SQL injection: input `' OR '1'='1` in search field → verify no error or data exposure
- [ ] Verify file upload: attempt to upload a `.php` file as event banner → verify rejection
- [ ] Verify rate limiting: make 6 rapid login attempts → verify 429 response
- [ ] Confirm `APP_DEBUG=false` returns clean 500 page without stack trace
- [ ] Check all `.env` secrets are not exposed in any response headers or error pages

---

## PHASE 9 — Documentation & Release
> Week 11 · Final documentation, repository setup, and initial release.

### 9.1 README.md

- [ ] >> `README.md` at project root — must include:
  - [ ] Project name, logo, and one-line description
  - [ ] Badges: License (GPL-3.0), PHP version, Laravel version, Filament version
  - [ ] Screenshots (at least 3): Event listing, Admin dashboard, Full calendar
  - [ ] Feature list (bullet points)
  - [ ] Prerequisites section
  - [ ] Installation guide (step by step, copy-pasteable commands)
  - [ ] `.env` configuration guide (reference `.env.example`)
  - [ ] Running the development server instructions
  - [ ] Running tests instructions
  - [ ] Contributing section (link to `CONTRIBUTING.md`)
  - [ ] License section (GPL-3.0 with link)

### 9.2 Contributing Guide

- [ ] >> `CONTRIBUTING.md`
  - [ ] How to fork and set up the project
  - [ ] Branch naming convention: `feature/`, `fix/`, `docs/`, `chore/`
  - [ ] Commit message convention (Conventional Commits)
  - [ ] Pull request checklist
  - [ ] Code style guide (Pint + PHPStan requirements)
  - [ ] How to run tests before submitting PR

### 9.3 Code of Conduct

- [ ] >> `CODE_OF_CONDUCT.md` — use the Contributor Covenant v2.1 template, replace `[INSERT CONTACT METHOD]` with the project contact email

### 9.4 Environment Example File

- [ ] >> `.env.example` — ensure it contains every variable from the actual `.env` with:
  - [ ] Blank values for secrets (passwords, keys)
  - [ ] Inline comments explaining each variable
  - [ ] Mailpit configuration as defaults for development

### 9.5 License File

- [ ] >> `LICENSE` at project root — full text of GNU General Public License v3.0
- [ ] Add license header comment to all PHP files (can use Pint/PHP-CS-Fixer to automate)

### 9.6 Changelog

- [ ] >> `CHANGELOG.md`
  - [ ] Header: `# Changelog - Eventra (EMS)`
  - [ ] `## [1.0.0] - YYYY-MM-DD` section with full feature list under `### Added`

### 9.7 GitHub Repository Final Setup

- [ ] Set repository visibility: public
- [ ] Add repository description: `Eventra is an open-source, organization-focused event management system built on Laravel 12 and Filament v4...`
- [ ] Add all 20 topics/tags as listed in `project_overview.md`
- [ ] Upload 3+ screenshots to repository `docs/screenshots/` directory
- [ ] Configure GitHub repository Settings:
  - [ ] Branch protection rules on `main`: require PR, require CI to pass, no direct push
  - [ ] Enable Dependabot alerts
  - [ ] Enable secret scanning
- [ ] Create issue templates: Bug Report, Feature Request
- [ ] Create PR template: `PULL_REQUEST_TEMPLATE.md`

### 9.8 First Release Tag

- [ ] Ensure all Phase 1–8 checklist items are complete
- [ ] Run full test suite one final time: `./vendor/bin/pest --coverage`
- [ ] Run `./vendor/bin/pint --test` — zero violations
- [ ] Run `./vendor/bin/phpstan analyse` — zero errors
- [ ] Merge `develop` → `main` via PR
- [ ] Create release tag: `git tag -a v1.0.0 -m "chore: initial public release of Eventra v1.0.0"`
- [ ] Push tag: `git push origin v1.0.0`
- [ ] Create GitHub Release from tag with changelog content
- [ ] !! Verify the released version installs cleanly from scratch following the README

---

## ONGOING — Post-Release Maintenance Checklist

> Run these checks on every sprint/release cycle.

- [ ] Run `composer outdated` — review and update dependencies
- [ ] Run `npm outdated` — review and update frontend dependencies
- [ ] Run `./vendor/bin/pest --coverage --min=80` — maintain coverage threshold
- [ ] Run `./vendor/bin/phpstan analyse` — maintain zero errors
- [ ] Run Lighthouse on key pages — maintain scores ≥ 90
- [ ] Check Laravel security advisories at `https://laravel-news.com/security`
- [ ] Check Filament releases for patch updates
- [ ] Rotate application key if there is any suspicion of compromise
- [ ] Verify backup is running and test restoration monthly
- [ ] Review activity log for any suspicious admin actions

---

*Checklist version: 1.0 · Project: Eventra (EMS) · Based on project_overview.md v1.0*
*Follow this checklist top-to-bottom without skipping phases. Each phase builds on the previous.*
