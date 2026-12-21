# Architecture

Eventra is structured as a modular Laravel 13 monolith combining server-rendered Blade views, reactive Livewire 4 components, a Filament 5 administration panel, and explicit service-layer domain workflows.

## Domain Layers

### 1. Models (`app/Models/`)
- **`User`**: Implements `FilamentUser`, `HasAvatar`, `HasMedia`, `MustVerifyEmail`, and Spatie `HasRoles`. Tracks account status (`active`, `restricted`, `banned`), soft deletes, organization memberships with pivot roles (`owner`, `admin`, `member`), and generates zero-network inline SVG monogram avatars via `getAvatarUrl()`.
- **`Event`**: Central domain entity with lifecycle statuses (`pending`, `approved`, `denied`, `cancelled`), `is_featured`, `denial_reason`, `approved_by`, soft deletes, Spatie MediaLibrary `banner` collection, and query scopes (`approved`, `pending`, `denied`, `featured`, `upcoming`, `search`).
- **`Organization`**: Multi-member tenant unit with `pending`, `active`, and `inactive` states. `User::resolveOrganizationIdForEventSubmission()` prioritizes `owner -> admin -> member` on active organizations before falling back to pending memberships.
- **`Venue`**: Physical or virtual spaces with capacity and `active`/`inactive` status.
- **`Category`**: Event taxonomy with hex `color_code` propagated to FullCalendar events and UI badges.
- **`Attendee`**: Tracks event registrations (`registered`, `attended`, `cancelled`) and `reminder_sent_at` timestamps.
- **`Comment`**: Supports nested replies (`parent_id`), moderation visibility (`is_hidden`, `hidden_by`), soft deletes, and polymorphic reactions.
- **`Reaction`**: Polymorphic (`target_type`, `target_id`) supporting `like`, `love`, `heart`, `fire`, `celebrate`, and `clap`.
- **`Setting`**: Key-value runtime configuration store with typed casting (`boolean`, `integer`, `string`).

### 2. Services (`app/Services/`)
- **`EventService`**: Orchestrates `submit()`, `approve()`, `deny()`, `cancel()`, and unique `generateSlug()`. Dispatches `EventApproved` and `EventDenied` domain events and notifies organizers.
- **`IcsExportService`**: Builds RFC 5545 `.ics` feeds with CRLF injection protection.
- **`VenueConflictService`**: Evaluates overlapping `[start_date, end_date]` windows against `approved` and `pending` events at the same venue, handling open-ended events and optional `$excludeEventId` on updates.
- **`CommentService`**: Handles top-level comments, threaded replies, profanity filtering, moderator hiding, and soft deletion with targeted notifications.
- **`DatabaseProvisioner`**: Automatically invoked on `migrate*` console commands via `AppServiceProvider` to create missing SQLite files or provision MySQL/PostgreSQL databases safely.

### 3. Observers & Policies (`app/Observers/`, `app/Policies/`)
- **`EventObserver`**: Auto-generates unique slugs via `App\Helpers\SlugGenerator`, auto-assigns `organization_id` from organizer membership on creation, and validates venue conflicts on updates.
- **`CommentObserver`**: Synchronizes comment side effects and moderation state.
- **Policies**: `EventPolicy`, `CommentPolicy`, `UserPolicy`, and `RolePolicy` enforce ownership and Spatie permissions consistently across web controllers and Filament resources.

### 4. Reactive Components (`app/Livewire/`)
- `EventSearch`: Real-time filtering by search query, category, venue, and sort order over approved events.
- `EventSubmissionWizard`: 3-step submission wizard with live `checkConflicts()`, custom date/time composition, future-date validation, and banner upload.
- `EventRegistration` & `EventAttendeeList`: Capacity-aware attendee registration and organizer attendance tracking.
- `EventComments` & `EventReactions`: Threaded discussions and rate-limited reaction toggling.
- `NotificationBell`: Real-time unread notification counter and read-state management.

### 5. Filament 5 Admin Panel (`app/Filament/`)
- **7 Resources**: Events, Organizations (with `Add Member` header action), Venues, Categories, Comments, Users, plus Filament Shield Roles and Spatie Activity Log.
- **7 Widgets**: `StatsOverviewWidget`, `EventsSummaryChart`, `EventTrendChartWidget`, `UserActivityChart` (database-agnostic), `UserRegistrationsWidget`, `VenueUsageChart`, and `LatestPendingEventsWidget`.
- **Custom Pages**: `Reports` (`ViewReports` streaming CSV exports) and `Settings` (`ManageSettings` general settings, maintenance mode, whitelisted Artisan maintenance commands, SQLite/MySQL SQL export/download, and confirmation-gated import/reset).

## Frontend Architecture
- **Tailwind CSS 4 + Vite 8**: Compiled via `@tailwindcss/vite` into `public/build/`.
- **Design System**: Architectural Hairline-Canvas using semantic `--ev-*` CSS custom properties in `resources/css/app.css` with synchronized Light/Dark switching (`localStorage` + `prefers-color-scheme`) and self-hosted `JetBrainsMono Nerd Font` `.woff2` files.
- **Calendar**: FullCalendar 6 (`daygrid`, `timegrid`, `list`, `interaction`) consuming `/calendar/events`.

## Services & Filament Resources

- **Core Services**: `EventService`, `VenueConflictService`, `IcsExportService` (RFC 5545 `.ics` export with CRLF injection protection), `DatabaseProvisioner`.
- **Filament 5 Admin Resources (7)**: `ActivityLogResource`, `AttendeeResource`, `CategoryResource`, `CommentResource`, `EventResource`, `OrganizationResource`, `VenueResource` (plus `UserResource` and custom `Reports`/`Settings` pages).
- **In-App 2D Outlined Icon Suite**: 10 headless Blender 3.4.1 Cycles-rendered 128x128 RGBA PNG icons (`approval`, `attendees`, `bell`, `calendar`, `events`, `export`, `organizations`, `pending`, `submit`, `venues`) rendered via `<x-blender-icon />`.
