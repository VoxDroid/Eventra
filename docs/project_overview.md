# EMS — Eventra
### Event Management System · Project Overview

---

**Full Name:** Event Management System (EMS)
**Alias / Second Name:** **Eventra** *(Events + Central — your central hub for organized, conflict-free event scheduling)*
**License:** GNU General Public License v3.0 (GPL-3.0)
**Repository Description:** Eventra is an open-source, organization-focused event management system built on Laravel 12 and Filament v4. It enables users to submit, manage, and track events with role-based access control, approval workflows, forum-like interaction, and a full calendar view — designed for universities, institutions, and structured organizations.

---

## GitHub Repository Tags

```
laravel, filament, event-management, php, mysql, livewire, tailwindcss,
spatie-permissions, role-based-access-control, admin-panel, blade,
full-calendar, university, scheduling, facility-management, pest-testing,
open-source, gpl-v3, event-scheduling, approval-workflow
```

---

## Table of Contents

1. [Project Summary](#1-project-summary)
2. [Goals & Objectives](#2-goals--objectives)
3. [Technology Stack](#3-technology-stack)
4. [System Architecture](#4-system-architecture)
5. [Roles & Permissions Model](#5-roles--permissions-model)
6. [Database Schema](#6-database-schema)
7. [Feature Specification](#7-feature-specification)
   - 7.1 [Public / Blade Frontend](#71-public--blade-frontend)
   - 7.2 [Admin Panel (Filament v4)](#72-admin-panel-filament-v4)
8. [UI/UX Design Guidelines](#8-uiux-design-guidelines)
9. [Mail Configuration](#9-mail-configuration)
10. [Testing Strategy](#10-testing-strategy)
11. [Pre-commit & Code Quality Pipeline](#11-pre-commit--code-quality-pipeline)
12. [Performance Optimizations](#12-performance-optimizations)
13. [Error Handling & Custom Pages](#13-error-handling--custom-pages)
14. [Pagination Strategy](#14-pagination-strategy)
15. [Responsiveness](#15-responsiveness)
16. [Security Considerations](#16-security-considerations)
17. [Directory Structure](#17-directory-structure)
18. [Environment Configuration](#18-environment-configuration)
19. [Deployment Notes](#19-deployment-notes)
20. [Development Roadmap / Milestones](#20-development-roadmap--milestones)

---

## 1. Project Summary

**Eventra (EMS)** is a full-featured, open-source Event Management System designed for structured organizations such as universities, colleges, government offices, and institutions. Its primary purpose is to centralize event submission, approval, scheduling, and interaction — preventing facility conflicts, eliminating scheduling collisions, and providing a transparent, organized queue for space and resource usage.

The system is split into two distinct surfaces:

- **Public Frontend** — Blade-rendered, custom-designed interface where authenticated users can browse events, submit new events, comment, react (like/love/heart/fire/clap/celebrate), and interact with the community in a forum-style environment.
- **Admin Panel** — Built entirely on **Filament v4**, this panel is accessible only to staff/administrators and handles all backend governance: approvals, denials, user bans, role/permission management, content moderation, and system-level database management.

---

## 2. Goals & Objectives

- Provide a single, conflict-free queue for event and facility scheduling within an organization.
- Allow regular users to propose events through a submission workflow that requires admin approval before going live.
- Enable forum-like community interaction: threaded comments and polymorphic reactions on events/comments.
- Enforce strict role-based access control (RBAC) via Filament Shield v4 and Spatie Laravel Permission v6.
- Offer administrators a powerful, modern panel to govern users, events, roles, permissions, and system health.
- Ensure the system is fully responsive across all devices and screen resolutions.
- Maintain code quality through automated linters, formatters, type checkers, and pre-commit hooks.
- Provide comprehensive unit and UI/browser tests for confidence in every release.
- Support switchable mail drivers (Mailpit for development, SMTP/SES/etc. for production).

---

## 3. Technology Stack

### Backend

| Technology | Version | Purpose |
|---|---|---|
| **PHP** | ^8.2 | Runtime (8.3 recommended for performance) |
| **Laravel** | ^12.0 | Core framework |
| **Filament** | ^4.0 | Admin panel framework (stable since Aug 12, 2025) |
| **Filament Shield** | ^4.0 | RBAC integration for Filament panels (Filament v4 compatible) |
| **Spatie Laravel Permission** | ^6.0 | Underlying roles & permissions engine |
| **Spatie Laravel Activity Log** | ^4.0 | Audit log / activity tracking |
| **Spatie Laravel Media Library** | ^11.0 | File & image management (event banners, avatars) |
| **Laravel Sanctum** | ^4.0 | API token authentication (if API needed later) |
| **Laravel Socialite** | ^5.0 | OAuth login (Google, etc. — optional phase) |
| **Laravel Horizon** | ^5.0 | Queue monitoring (optional but recommended) |
| **Laravel Telescope** | ^5.0 | Debug/introspection tool (dev only) |
| **Laravel Pint** | ^1.0 | PHP code formatter (PSR-12 / Laravel preset) |
| **Larastan / PHPStan** | ^3.0 | Static analysis & type checking |
| **Rector** | ^2.0 | Automated PHP code upgrades |
| **Pest** | ^3.0 | PHP testing framework (unit + feature) |
| **Pest Laravel Plugin** | ^3.0 | Laravel-specific Pest helpers |
| **Laravel Dusk** | ^8.0 | Browser/UI end-to-end testing |

### Frontend

| Technology | Version | Purpose |
|---|---|---|
| **Tailwind CSS** | ^4.0 | Utility-first CSS (required by Filament v4) |
| **Alpine.js** | ^3.0 | Lightweight JS reactivity for Blade pages (bundled with Livewire) |
| **Livewire** | ^3.0 | Full-stack reactive components (bundled with Filament) |
| **Vite** | ^6.0 | Asset bundling and hot module replacement |
| **FullCalendar** | ^6.0 | Interactive calendar library (events display) |
| **Heroicons** | ^2.0 | Consistent icon system (no emojis, icon-only design) |
| **Animate.css** | ^4.0 | CSS animation library for transitions and interactions |
| **GSAP (GreenSock)** | ^3.0 | Advanced JavaScript animations (splash intro, page transitions) |

### Database & Cache

| Technology | Version | Purpose |
|---|---|---|
| **MySQL** | ^8.0 | Primary relational database |
| **Redis** | ^7.0 | Cache, session, and queue backend |

### Mail

| Technology | Environment | Purpose |
|---|---|---|
| **Mailpit** | Development | Local SMTP catcher / mail testing UI |
| **SMTP / SES / Mailgun** | Production | Configurable via `.env` |

### DevOps / Tooling

| Tool | Purpose |
|---|---|
| **pre-commit** | Git hook framework (runs linters, formatters, checks on commit) |
| **PHP CS Fixer** | Additional PHP code style fixer |
| **ESLint** | JavaScript linting for frontend assets |
| **Prettier** | JavaScript/CSS/JSON formatting |
| **Commitlint** | Enforce conventional commit messages |
| **GitHub Actions** | CI/CD pipeline (lint, test, build on every push/PR) |

---

## 4. System Architecture

```
┌──────────────────────────────────────────────────────────────────────┐
│                        EMS — Eventra                                 │
├──────────────────────────┬───────────────────────────────────────────┤
│   PUBLIC FRONTEND        │        ADMIN PANEL                        │
│   (Blade + Alpine.js     │        (Filament v4 + Livewire)           │
│    + Tailwind CSS v4)    │                                           │
│                          │   /admin  (protected by Filament Shield)  │
│   /                Home  │   Dashboard     Widgets & Stats           │
│   /events          List  │   Events Mgmt   Approve / Deny / Edit     │
│   /events/{slug}  Detail │   Users Mgmt    Ban / Restrict / Promote  │
│   /events/create  Submit │   Comments      Moderate / Delete         │
│   /calendar       View   │   Roles/Perms   Shield RBAC UI            │
│   /profile        Edit   │   Activity Log  Spatie Activity Log       │
│   /login          Auth   │   DB Manager    Migration & Backup UI     │
│   /register       Auth   │   Settings      System Configuration      │
│   /dashboard      User   │   Reports       Statistics & Export       │
├──────────────────────────┴───────────────────────────────────────────┤
│                     LARAVEL 12 APPLICATION LAYER                     │
│                                                                      │
│  Controllers │ Models │ Policies │ Services │ Jobs │ Notifications  │
├──────────────────────────────────────────────────────────────────────┤
│                     DATA & INFRASTRUCTURE LAYER                      │
│                                                                      │
│     MySQL 8.0       Redis 7.0      Queue (Redis)      Mail           │
│   (primary DB)     (cache/sess)   (jobs/notifs)   (Mailpit→SMTP)    │
└──────────────────────────────────────────────────────────────────────┘
```

### Request Lifecycle

```
Browser Request
      │
      ▼
Laravel Router (routes/web.php  /  routes/admin.php)
      │
      ├──► Public Routes ──► Middleware (auth, throttle)
      │         │
      │         ▼
      │    Controller / Livewire Component
      │         │
      │         ▼
      │    Service Layer (EventService, CommentService, etc.)
      │         │
      │         ▼
      │    Eloquent Models + Policies
      │         │
      │         ▼
      │    MySQL via Query Builder / Eloquent
      │         │
      │         ▼
      │    Blade View + Alpine.js (rendered HTML)
      │
      └──► Admin Routes ──► Filament Panel Middleware
                │
                ▼
           Filament v4 Resources / Pages / Widgets
                │
                ▼
           Livewire Components (server-side rendering)
                │
                ▼
           Eloquent Models + Shield Policies
```

---

## 5. Roles & Permissions Model

### Default Roles

| Role | Scope | Description |
|---|---|---|
| `super_admin` | Full system | Unrestricted access to all panels, resources, pages, and widgets. Assigned to the system owner/handler. |
| `admin` | Panel access | Can manage events, users, comments. Cannot modify roles/permissions of other admins. |
| `moderator` | Partial panel | Can moderate comments and manage event content. Limited to content management resources. |
| `organizer` | Frontend | Authenticated user who can submit events. Events require approval before going live. |
| `member` | Frontend | Standard authenticated user. Can browse events, comment, and react (like/love/heart/fire/clap/celebrate). |
| `restricted` | Frontend | User whose submissions or interactions are limited by admin action. Cannot submit events. |
| `banned` | None | User is blocked from all frontend interactions and cannot log in. |

### Permission Groups (generated by Filament Shield v4)

Each Filament Resource auto-generates the following permissions via Shield:

- `ViewAny:EventResource`
- `View:EventResource`
- `Create:EventResource`
- `Update:EventResource`
- `Delete:EventResource`
- `DeleteAny:EventResource`
- `ForceDelete:EventResource`
- `Restore:EventResource`

The same pattern applies to: `UserResource`, `CommentResource`, `RoleResource`, `PermissionResource`, `ActivityLogResource`, `CategoryResource`, `VenueResource`, `ReportResource`.

Custom permissions:
- `ApproveEvent` — Allow approving submitted events
- `DenyEvent` — Allow denying submitted events
- `BanUser` — Allow banning a user
- `RestrictUser` — Allow restricting a user's submission rights
- `ModerateComment` — Allow deleting or hiding comments
- `AccessDatabaseManager` — Allow access to the DB management page
- `ManageOrganizationMembers` — Allow adding/updating organization membership in admin
- `ExportReports` — Allow generating and downloading reports
- `ManageSettings` — Allow modifying system settings
- Seeder behavior: default accounts/roles/custom permissions are reseeded after database reset, and `super_admin` is synced to all existing permissions by default.

---

## 6. Database Schema

### Core Tables

#### `users`
```
id              bigint PK
name            varchar(255)
username        varchar(100) UNIQUE
email           varchar(255) UNIQUE
password        varchar(255)
avatar          varchar(500) NULL
bio             text NULL
status          enum('active','restricted','banned') DEFAULT 'active'
email_verified_at timestamp NULL
remember_token  varchar(100) NULL
created_at      timestamp
updated_at      timestamp
deleted_at      timestamp NULL (SoftDeletes)
```

#### `events`
```
id              bigint PK
user_id         bigint FK → users.id
category_id     bigint FK → categories.id
venue_id        bigint FK → venues.id
organization_id bigint FK → organizations.id NULL
title           varchar(255)
slug            varchar(255) UNIQUE
content         longtext NULL
start_date      datetime
end_date        datetime NULL
status          enum('pending','approved','denied','cancelled') DEFAULT 'pending'
is_featured     boolean DEFAULT false
capacity        int DEFAULT 0
reason          text NULL
approved_by     bigint FK → users.id NULL
approved_at     timestamp NULL
created_at      timestamp
updated_at      timestamp
deleted_at      timestamp NULL (SoftDeletes)
```

#### `categories`
```
id              bigint PK
name            varchar(100)
slug            varchar(100) UNIQUE
color_code      varchar(7) DEFAULT '#4338ca'
description     text NULL
icon            varchar(50) NULL
created_at      timestamp
updated_at      timestamp
```

#### `venues`
```
id              bigint PK
name            varchar(255)
slug            varchar(255) UNIQUE
address         varchar(500)
capacity        int
description     text NULL
contact_email   varchar(255) NULL
contact_phone   varchar(255) NULL
status          enum('active','inactive','maintenance') DEFAULT 'active'
created_at      timestamp
updated_at      timestamp
```

#### `comments`
```
id              bigint PK
event_id        bigint FK → events.id
user_id         bigint FK → users.id
parent_id       bigint FK → comments.id NULL  -- threaded / nested comments
content         text
is_hidden       boolean DEFAULT false
hidden_by       bigint FK → users.id NULL
hidden_at       timestamp NULL
created_at      timestamp
updated_at      timestamp
deleted_at      timestamp NULL (SoftDeletes)
```

#### `reactions`
```
id              bigint PK
target_type     varchar(255)  -- polymorphic (Event or Comment)
target_id       bigint
user_id         bigint FK → users.id
type            enum('like','love','heart','fire','celebrate','clap')
created_at      timestamp
updated_at      timestamp

UNIQUE(target_type, target_id, user_id)
```

#### `attendees`
```
id              bigint PK
event_id        bigint FK → events.id
user_id         bigint FK → users.id
status          enum('registered','attended','no_show') DEFAULT 'registered'
reminder_sent_at timestamp NULL
created_at      timestamp
updated_at      timestamp

UNIQUE(user_id, event_id)
```

#### `notifications` (Laravel default)
```
id              uuid PK
type            varchar(255)
notifiable_type varchar(255)
notifiable_id   bigint
data            json
read_at         timestamp NULL
created_at      timestamp
updated_at      timestamp
```

#### `activity_log` (Spatie)
```
id              bigint PK
log_name        varchar(255) NULL
description     text
subject_type    varchar(255) NULL
subject_id      bigint NULL
causer_type     varchar(255) NULL
causer_id       bigint NULL
properties      json NULL
created_at      timestamp
updated_at      timestamp
```

#### Spatie Permission Tables
- `roles`
- `permissions`
- `model_has_roles`
- `model_has_permissions`
- `role_has_permissions`

#### Spatie Media Library Tables
- `media`

---

## 7. Feature Specification

### 7.1 Public / Blade Frontend

#### Authentication
- Registration with email verification
- Login with remember-me functionality
- Password reset via email
- Profile edit: name, username, avatar, bio, password change
- Email change with re-verification

#### Dashboard (Authenticated User)
- Summary cards: upcoming registered events, events submitted, pending events
- Quick actions: submit event, browse events, view calendar
- Recent activity feed (events approved, comments received)
- Notification bell with dropdown listing unread notifications

#### Event Browse & Discovery
- Paginated event listing (cursor-based pagination for performance)
- Filter by: category, venue, date range, status
- Search by: title, description keywords
- Sort by: newest, oldest, most liked, upcoming
- Featured events section at the top
- Event card shows: banner, title, date, venue, category badge, like count, comment count
- Home page fallback UX: explicit empty-state cards for featured events, categories, and upcoming events when there is no data

#### Event Detail Page
- Full event description with rich formatting
- Event metadata: organizer, date/time, venue, category, status badge
- Organizer-managed attendance notice on event detail (public self-registration controls removed)
- Reaction buttons with animated counters (`like`, `love`, `heart`, `fire`, `clap`, `celebrate`)
- Comment section:
  - Threaded/nested comments (1 level deep)
  - Polymorphic reactions on comments
  - Reply button
  - Markdown-lite formatting in comments
  - Pagination within comments (load more)
  - Edit / delete own comment
- Share event via link (copy-to-clipboard)
- Report event (sends notification to admin)

#### Event Submission (Authenticated, non-banned/restricted users)
- Multi-step form:
  - Step 1: Basic Info (title, category, description)
  - Step 2: Schedule (custom date + time picker controls, bright white picker indicators, venue selection with conflict detection)
  - Step 3: Details (max attendees, banner image upload, additional notes)
  - Step 4: Review & Submit
- Progress timeline connector is aligned to step indicators for a consistent guided-flow layout on mobile and desktop
- Venue conflict checker: shows warning if venue is already booked for the requested time slot
- Submission availability is centrally controlled by the `allow_submissions` setting (disabled state returns 403)
- Submission creates event with `status = pending` and sends notification to admin
- User receives email confirmation that their submission is under review

#### Full Calendar Page
- Interactive FullCalendar.js v6 integration
- View modes: Month, Week, Day, Agenda/List
- Only shows **approved** events publicly
- Color-coded by category
- Click event behavior: authenticated users get preview modal; guests are redirected directly to full event details
- Mini legend for category colors
- Authenticated users see their own pending events (greyed out / different style)

#### User Profile Page
- Public profile: avatar, username, bio, and approved submitted events
- Private profile edit: update core profile fields, avatar, email (with re-verification), and password
- Dashboard surfaces personal submission counts, recent pending items, and unread notifications

#### Organization Directory & Requests
- Public organization listing and profile pages
- Authenticated users can request a new organization via a dedicated request form
- Requests are stored as `pending` organizations and use unique slug generation
- Requesting user is attached as an owner/member through the organization-user pivot for admin follow-up

#### Notifications
- Real-time (Livewire polling or Echo + Pusher-compatible driver)
- Types:
  - Event approved/denied
  - New comment on your event
  - Reply to your comment
  - Event reminder (24h before)
  - System announcements
- Mark as read / Mark all as read
- Notification preference settings

---

### 7.2 Admin Panel (Filament v4)

#### Admin Dashboard
- Stats overview widgets:
  - Total users (with trend chart)
  - Total events (pending / approved / denied breakdown)
  - Total comments
  - Active venues count
  - Monthly event submission trend (bar/line chart)
- Latest pending event submissions table widget with quick approve/deny actions
- Recent user registrations table widget
- Latest activity log entries
- System health check indicators (queue status, mail connectivity, cache status)

#### Event Management Resource
- Full CRUD for events
- Bulk actions: approve selected, deny selected, delete selected
- Advanced filters: status, category, venue, date range, organizer
- Inline status badge with color indicators
- View event detail in slide-over panel before approving/denying
- Approval action: single click with optional notification to user
- Denial action: modal with required `reason` field and email notification
- Manage event banners (via Spatie Media Library)
- Edit any event detail regardless of original author
- Force delete / soft delete / restore (with SoftDeletes)
- Timeline/history section on each event showing all status changes

#### User Management Resource
- Full CRUD for users
- View user profile, roles, submitted events, comments
- Assign / revoke roles (Shield-powered role selector)
- Ban user action: disables login, sets status to `banned`
- Restrict user action: sets status to `restricted`, prevents event submission
- Unban / unrestrict with single action
- Impersonate user (view the site as that user) via `lab404/laravel-impersonate`
- Bulk actions: ban selected, restrict selected, assign role to selected
- Filter by: role, status, email verification, date joined

#### Comment Management Resource
- Paginated list of all comments across all events
- Hide/unhide comment
- Delete comment (soft delete)
- Filter by: event, user, hidden status, date range
- View comment in context (link to event)
- Bulk actions: hide selected, delete selected

#### Category Management Resource
- Full CRUD for event categories
- Set category color (hex color picker)
- Set category icon (Heroicon name selector)
- Reorder categories (drag and drop)

#### Venue Management Resource
- Full CRUD for venues
- Set capacity, location, availability status
- View upcoming events scheduled at venue (relation manager)
- Conflict calendar view: see booked slots for a venue

#### Organization Management Resource
- Full CRUD for organizations in the Filament admin panel
- Status-aware organization handling (`pending` / active lifecycle)
- Manage contact metadata, descriptions, and ownership/membership relationships
- Permission-gated "Add Member" action on organization edit (`ManageOrganizationMembers`)

#### Roles & Permissions (Shield v4 UI)
- Shield-generated RoleResource: create/edit/delete roles
- Granular permission toggle matrix for each role
- Assign multiple permissions per role
- Guard-based permission assignment (web guard)
- Super Admin override (bypasses all policy checks)

#### Activity Log Resource (Spatie Activity Log)
- Searchable, filterable audit trail of all system events
- Shows: causer (who), action (what), subject (on what), timestamp
- Filter by: causer, subject type, log name, date range
- Non-destructive (read-only resource — no delete)
- Useful for compliance and accountability

#### Database Management Page
- Custom Filament Page (protected by `AccessDatabaseManager` permission)
- Newly rebuilt operations-deck interface with a distinct look and structure
- Dashboard-style telemetry rail (connection signal, table/row counts, latest export visibility)
- Runbook control cards for backup/import/export/reset flows
- One-click SQL export generation with downloadable file output
- Guided SQL import flow with optional reset-first mode (requires explicit confirmation)
- Safe reset operation (`migrate:fresh --seed`) with typed confirmation guard
- Reset workflow also re-generates Shield permissions and re-seeds role defaults so super_admin starts with all permissions selected
- Maintenance utilities panel: `cache:clear`, `config:clear`, `view:clear`, `route:clear`, `queue:restart` with command output window
- Recovery playbook + starter login account reminders shown after reset for faster recovery flow

#### Reports Page
- Export event reports as CSV/Excel (by date range, category, status)
- Export user registration reports
- Export comment activity reports
- Charts: events per month, top organizers, most popular venues
- Protected by `ExportReports` permission

#### Settings Page
- System name, logo, contact email
- Event submission toggle (enable/disable submissions globally)
- Require email verification toggle
- Max event duration setting
- Maintenance mode toggle (`down` / `up`) with admin recovery-safe behavior
- During maintenance mode, public routes show 503 while `/admin/*` and `/livewire/*` remain accessible for operators
- Mail driver settings display (read-only — modified via `.env`)
- Save action footer uses dedicated padding/separation so controls do not collide with upper settings containers
- Social login configuration (optional)

---

## 8. UI/UX Design Guidelines

### Core Principles
- **Avoid heavy gradients** — default to clean flat surfaces, with subtle status gradients allowed only in high-signal admin utility cards.
- **No emojis** — use Heroicons (v2) exclusively for all iconography.
- **Consistent icon color** — icons follow a single color palette across both the frontend and the admin panel. Icons should use the same tonal family (e.g., all within `slate`, `indigo`, or the theme's primary).
- **Clean typography** — Inter font (loaded locally via Filament v4 default), with clear hierarchy via weight and size rather than decoration.
- **Comfortable form controls** — all text inputs/selects/textarea controls use consistent horizontal padding and clear focus states.

### Color Palette

```
Primary:    #4F46E5  (Indigo 600)   — CTAs, active states, highlights
Secondary:  #64748B  (Slate 500)    — Neutral elements, labels, borders
Success:    #16A34A  (Green 600)    — Approved states, success toasts
Warning:    #D97706  (Amber 600)    — Pending states, warnings
Danger:     #DC2626  (Red 600)      — Denied states, errors, destructive actions
Neutral BG: #F8FAFC  (Slate 50)    — Page background
Card BG:    #FFFFFF  (White)        — Content cards
Border:     #E2E8F0  (Slate 200)    — All borders
Text Dark:  #0F172A  (Slate 900)    — Primary text
Text Muted: #64748B  (Slate 500)    — Secondary text
```

### Animations & Transitions

**Splash / Intro Screen:**
- GSAP-powered animated intro on first page load
- Logo fades and scales in, tagline types in character by character
- Transitions out smoothly when app is ready (max 2 seconds)
- Stored in `sessionStorage` to only play on first visit per session

**Page Transitions:**
- CSS `view-transitions` API (supported in modern browsers) for smooth page-to-page navigation
- Fallback: Alpine.js `x-transition` directives for fade-in/out on dynamic content

**Interaction Animations:**
- Button press: subtle scale-down (`scale-95`) with `transition-transform duration-100`
- Reactions: icon animates with a quick `scale-125` bounce via Alpine.js
- Comment submission: new comment fades in from bottom
- Form field focus: ring animation with `transition-shadow duration-200`
- Toast notifications: slide-in from top-right with auto-dismiss
- Modal / slide-over: smooth slide + fade with backdrop blur
- Skeleton loaders: pulsing shimmer effect while content loads
- Table rows: fade-in on load with stagger using GSAP

**Admin Panel Animations (Filament v4):**
- Leverage Filament v4's built-in partial rendering for instant feedback
- Custom CSS transitions on navigation items
- Notification toasts using Filament's built-in notification system with custom slide-in CSS

### Responsiveness

- **Breakpoints (Tailwind v4):** `sm` (640px), `md` (768px), `lg` (1024px), `xl` (1280px), `2xl` (1536px)
- Mobile-first design approach
- Navigation: hamburger menu on mobile, sidebar on tablet+, full nav on desktop
- Calendar: switches from month view (desktop) to agenda/list view (mobile) automatically
- Tables: horizontal scroll on small screens with sticky first column
- Admin panel: Filament v4 is responsive out of the box; customized sidebar collapse behavior

---

## 9. Mail Configuration

### Development (Mailpit)

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@eventra.local"
MAIL_FROM_NAME="${APP_NAME}"
```

Access Mailpit UI at: `http://localhost:8025`

Start with Mailpit: `mailpit` (or via Docker: `docker run -d -p 1025:1025 -p 8025:8025 axllent/mailpit`)

### Production (switch via .env only)

```env
# For SMTP
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=yourpassword
MAIL_ENCRYPTION=tls

# For SES
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...

# For Mailgun
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=...
MAILGUN_SECRET=...
```

No code changes are required when switching from Mailpit to production — only `.env` values change.

### Email Types Sent by Eventra

| Trigger | Recipient | Template |
|---|---|---|
| User registration | New user | `emails.verify-email` |
| Password reset | Requesting user | `emails.reset-password` |
| Event submission | Submitting user | `emails.event-submitted` |
| Event approved | Event organizer | `emails.event-approved` |
| Event denied | Event organizer | `emails.event-denied` |
| Event reminder (24h) | Registered attendees | `emails.event-reminder` |
| New comment on event | Event organizer | `emails.new-comment` |
| Reply to comment | Parent commenter | `emails.comment-reply` |
| Account banned | Banned user | `emails.account-banned` |
| System announcement | All users (queued) | `emails.announcement` |

All emails are queued via Laravel's queue system to prevent blocking HTTP responses.

---

## 10. Testing Strategy

### Testing Framework

- **Pest v3** for all PHP tests (unit + feature + integration)
- **Laravel Dusk v8** for browser/UI end-to-end tests
- **Pest Laravel Plugin v3** for Laravel-specific helpers (`actingAs`, `assertDatabaseHas`, etc.)

### Test Configuration

```
tests/
├── Unit/
│   ├── Models/
│   │   ├── EventTest.php           -- Model methods, scopes, relationships
│   │   ├── UserTest.php            -- User methods, role checks
│   │   ├── CommentTest.php
│   │   └── ReactionTest.php
│   ├── Services/
│   │   ├── EventServiceTest.php    -- Approval logic, conflict detection
│   │   └── CommentServiceTest.php
│   └── Helpers/
│       └── SlugGeneratorTest.php
├── Feature/
│   ├── Auth/
│   │   ├── RegistrationTest.php
│   │   ├── LoginTest.php
│   │   └── PasswordResetTest.php
│   ├── Events/
│   │   ├── EventSubmissionTest.php  -- Submit, validation, conflict check
│   │   ├── EventApprovalTest.php    -- Approve/deny flow
│   │   └── EventListingTest.php     -- Filters, search, pagination
│   ├── Comments/
│   │   ├── CommentCreationTest.php
│   │   └── CommentModerationTest.php
│   ├── Reactions/
│   │   └── ReactionTest.php
│   ├── Admin/
│   │   ├── UserManagementTest.php   -- Ban, restrict, promote
│   │   ├── RolesPermissionsTest.php
│   │   └── DashboardTest.php
│   └── Notifications/
│       └── NotificationTest.php
└── Browser/     (Dusk)
    ├── Auth/
    │   ├── LoginTest.php
    │   └── RegistrationTest.php
    ├── Events/
    │   ├── EventBrowseTest.php
    │   ├── EventSubmitTest.php
    │   └── EventDetailTest.php     -- Comments, likes, reactions
    ├── Calendar/
    │   └── CalendarViewTest.php
    └── Admin/
        ├── DashboardTest.php
        └── EventApprovalTest.php
```

### Test Database

Use an in-memory SQLite database for unit/feature tests (fast) and a separate MySQL test database for Dusk browser tests:

```env
# .env.testing
DB_CONNECTION=sqlite
DB_DATABASE=:memory:

# phpunit.xml override for browser tests
DB_CONNECTION=mysql
DB_DATABASE=eventra_testing
```

### Coverage

Run coverage report with:
```bash
php artisan test --coverage --min=80
```

Target: **minimum 80% code coverage** across all unit and feature tests.

---

## 11. Pre-commit & Code Quality Pipeline

### Pre-commit Framework

Uses the `pre-commit` Python-based framework with `.pre-commit-config.yaml` at the project root.

Install:
```bash
pip install pre-commit
pre-commit install
```

### `.pre-commit-config.yaml`

```yaml
repos:
  # --- PHP Formatter ---
  - repo: local
    hooks:
      - id: laravel-pint
        name: Laravel Pint (PHP Formatter)
        entry: ./vendor/bin/pint
        language: system
        types: [php]
        pass_filenames: false

  # --- PHP Static Analysis / Type Checker ---
  - repo: local
    hooks:
      - id: phpstan
        name: PHPStan / Larastan (Type Checker)
        entry: ./vendor/bin/phpstan analyse --memory-limit=512M
        language: system
        types: [php]
        pass_filenames: false

  # --- PHP Linter ---
  - repo: local
    hooks:
      - id: php-lint
        name: PHP Syntax Lint
        entry: php -l
        language: system
        types: [php]

  # --- Rector (Code Modernization) ---
  - repo: local
    hooks:
      - id: rector
        name: Rector (Dry Run - Automated Upgrades Check)
        entry: ./vendor/bin/rector process --dry-run
        language: system
        types: [php]
        pass_filenames: false

  # --- JavaScript Linter ---
  - repo: local
    hooks:
      - id: eslint
        name: ESLint (JS Linter)
        entry: npx eslint resources/js --ext .js,.vue
        language: system
        types: [javascript]
        pass_filenames: false

  # --- Prettier (JS/CSS/JSON Formatter) ---
  - repo: local
    hooks:
      - id: prettier
        name: Prettier (JS/CSS/JSON Formatter)
        entry: npx prettier --write
        language: system
        types: [javascript, css, json]

  # --- Vite Build Check ---
  - repo: local
    hooks:
      - id: vite-build
        name: Vite Build Check
        entry: npm run build
        language: system
        pass_filenames: false
        stages: [pre-push]

  # --- Pest Tests (fast unit tests only) ---
  - repo: local
    hooks:
      - id: pest-unit
        name: Pest Unit Tests
        entry: ./vendor/bin/pest --testsuite=Unit
        language: system
        pass_filenames: false
        stages: [pre-push]

  # --- Commit Message Linting ---
  - repo: https://github.com/commitizen-tools/commitizen
    rev: v3.29.1
    hooks:
      - id: commitizen
        stages: [commit-msg]

  # --- Trailing whitespace / file hygiene ---
  - repo: https://github.com/pre-commit/pre-commit-hooks
    rev: v4.6.0
    hooks:
      - id: trailing-whitespace
      - id: end-of-file-fixer
      - id: check-yaml
      - id: check-json
      - id: check-merge-conflict
      - id: mixed-line-ending
        args: ['--fix=lf']
```

### Commit Convention

Enforced by Commitizen / Commitlint using Conventional Commits:

```
type(scope): short description

Types: feat, fix, docs, style, refactor, perf, test, build, ci, chore, revert
Scope: events, users, comments, admin, auth, calendar, notifications, etc.

Examples:
  feat(events): add venue conflict detection on submission
  fix(admin): correct approval notification not sending email
  test(comments): add unit tests for threaded comment creation
  docs: update installation guide in README
```

### GitHub Actions CI/CD

`.github/workflows/ci.yml` runs on every push and pull request:

```yaml
jobs:
  lint-and-format:
    - Laravel Pint (check mode)
    - PHPStan Level 6
    - ESLint
    - Prettier (check mode)

  test:
    - Pest (unit + feature, with SQLite)
    - Coverage report (minimum 80%)

  browser-test:
    - Laravel Dusk (MySQL test database)
    - Screenshot artifacts on failure

  build:
    - npm run build (Vite production build)
    - Verify no build errors
```

---

## 12. Performance Optimizations

### Application Level
- **Eager loading** — All Eloquent relationships are eager loaded to eliminate N+1 queries. Use `->with(['user', 'category', 'venue'])` on all collection queries.
- **Query optimization** — Use `select()` to retrieve only needed columns. Add database indexes on all foreign keys, status columns, and slug columns.
- **Caching** — Cache frequently read data (categories, venues, featured events) in Redis with a 5-minute TTL. Use `cache()->remember()` pattern.
- **Cursor pagination** — Use `cursorPaginate()` for the main event listing for O(1) pagination performance on large datasets.
- **Queue all heavy jobs** — Email sending, notification dispatch, activity logging, and report generation are all queued via Laravel Horizon.
- **Lazy collections** — Use `LazyCollection` for any bulk export or batch processing to avoid memory exhaustion.

### Frontend Level
- **Vite code splitting** — Separate vendor chunks from application code. Lazy-load FullCalendar and GSAP only on pages that need them.
- **Image optimization** — All uploaded images processed by Spatie Media Library with responsive conversions (thumb, medium, large). Serve WebP format where supported.
- **Alpine.js** — Avoid heavy SPA framework overhead. Use Alpine.js for UI interactions, keeping bundle size minimal.
- **Tailwind CSS v4 purge** — Production builds purge all unused utility classes automatically.
- **HTTP/2 Server Push** — Configure in production nginx to push critical CSS/JS.

### Database Level
```sql
-- Essential indexes
CREATE INDEX idx_events_status ON events(status);
CREATE INDEX idx_events_start_date ON events(start_date);
CREATE INDEX idx_events_user_id ON events(user_id);
CREATE INDEX idx_events_venue_id ON events(venue_id);
CREATE INDEX idx_events_category_id ON events(category_id);
CREATE INDEX idx_comments_event_id ON comments(event_id);
CREATE INDEX idx_reactions_target ON reactions(target_type, target_id);
CREATE INDEX idx_activity_log_causer ON activity_log(causer_type, causer_id);
```

- Use **MySQL query cache** for read-heavy queries
- **Connection pooling** via PgBouncer-equivalent (ProxySQL for MySQL in production)
- Enable `EXPLAIN ANALYZE` logging in development via Laravel Telescope

### Filament v4 Admin Panel Optimizations
- Use `partiallyRenderComponentsAfterStateUpdated()` on complex forms
- Use `skipRenderAfterStateUpdated()` on widgets that don't need re-render
- Table rendering in Filament v4 is already 2-3x faster than v3 out of the box
- Use `->deferLoading()` on dashboard widgets so they load asynchronously

---

## 13. Error Handling & Custom Pages

### Custom Error Pages

All error pages are styled with the same design system (no emojis, icon-based, consistent with the app theme). Located at `resources/views/errors/`.

| Error Code | Page File | Description |
|---|---|---|
| 400 | `400.blade.php` | Bad Request |
| 401 | `401.blade.php` | Unauthorized |
| 403 | `403.blade.php` | Forbidden (no permission) |
| 404 | `404.blade.php` | Page Not Found |
| 419 | `419.blade.php` | Page Expired (CSRF) |
| 429 | `429.blade.php` | Too Many Requests (throttled) |
| 500 | `500.blade.php` | Internal Server Error |
| 503 | `503.blade.php` | Service Unavailable / Maintenance Mode |

Each error page includes:
- The Eventra logo/wordmark
- Heroicon appropriate to the error type (e.g., `ExclamationTriangleIcon` for 500)
- Short, human-readable explanation of the error
- Navigation button back to home
- HTTP status code displayed clearly
- No stack traces in production

### Application Exception Handler

`app/Exceptions/Handler.php` customizations:
- Convert `ModelNotFoundException` → 404 response
- Convert `AuthorizationException` → 403 response
- Log all 5xx errors to a dedicated log channel with full context
- Integrate with Telescope in development for detailed debugging
- In production: send 500 errors to admin notification channel (Slack/mail)

### Filament Admin Panel Errors
- Filament v4 supports `errorNotifications(true)` — flash notifications replace full-screen error modals
- Custom error messages registered per status code via `registerErrorNotification()`

---

## 14. Pagination Strategy

### Frontend (Blade)

- **Cursor pagination** (`cursorPaginate(15)`) for the main event feed — most performant for large datasets
- **Standard pagination** (`paginate(20)`) for profile pages, my-events, and search results
- Custom Blade pagination component styled to match the design system (no emoji arrows — use Heroicons `ChevronLeftIcon` / `ChevronRightIcon`)
- Paginator linked via query string `?cursor=...` or `?page=...`
- Comments use a "Load More" button (infinite scroll-lite pattern via Livewire) instead of hard page breaks

### Admin Panel (Filament v4)

- Filament's built-in table pagination used for all admin resources
- Default records per page: 25
- Per-page selector: 10, 25, 50, 100
- Filament v4 tables support cursor pagination via `->paginationPageOptions([25, 50, 100])`

---

## 15. Responsiveness

### Breakpoint Strategy

| Breakpoint | Width | Layout Behavior |
|---|---|---|
| Mobile (default) | < 640px | Single column, collapsed nav (hamburger), list view |
| `sm` | ≥ 640px | Two columns for cards, full nav link labels |
| `md` | ≥ 768px | Sidebar becomes visible, filter panel inline |
| `lg` | ≥ 1024px | Three-column card grid, full sidebar |
| `xl` | ≥ 1280px | Wider content area, expanded widgets |
| `2xl` | ≥ 1536px | Max-width container centers content |

### Component-specific Responsiveness

- **Navigation:** Mobile hamburger drawer → Tablet top-nav → Desktop left sidebar
- **Event Cards:** Mobile 1-col → md 2-col → lg 3-col grid
- **Calendar:** Mobile list/agenda view → Tablet week view → Desktop month view (FullCalendar responsive API)
- **Admin Panel Tables:** Horizontal scroll on `<md`, column hiding on smaller screens (Filament v4 `->toggleable()` columns)
- **Forms:** Full width on mobile, two-column layout on `md+`; admin resource forms use breakpoint-aware schemas to prevent clipped or halved layouts
- **Modals:** Full-screen on mobile, centered dialog on desktop
- **Image Uploads:** Compressed on upload via Spatie Media Library responsive conversions

### Testing Responsiveness

- Laravel Dusk tests run at multiple viewport sizes (375px, 768px, 1280px)
- Playwright (optional addition) for cross-browser responsiveness testing

---

## 16. Security Considerations

- **CSRF Protection** — Enabled on all forms via Laravel's built-in CSRF middleware
- **XSS Prevention** — All user content escaped via Blade `{{ }}` syntax; use `{!! !!}` only for sanitized HTML (via `htmlspecialchars`)
- **SQL Injection** — All queries use Eloquent ORM or parameterized query builder
- **Rate Limiting** — Apply throttle middleware to: login (`5/min`), registration (`3/min`), event submission (`3/hour`), comment posting (`10/min`), reactions (`30/min`)
- **Authorization** — Every controller action and Filament resource protected by Policies enforced via Shield
- **File Upload Security** — Validate MIME type, file size limit (10MB), store files in non-public disk, serve via signed URLs for private files
- **Email Verification** — Required before users can submit events or comment
- **Password Hashing** — Bcrypt via Laravel Auth (Argon2id recommended for production via `config/hashing.php`)
- **Session Security** — `SESSION_SECURE_COOKIE=true` in production, `SESSION_SAME_SITE=strict`
- **HTTP Security Headers** (via middleware or nginx):
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Content-Security-Policy` (carefully configured)
  - `Referrer-Policy: strict-origin-when-cross-origin`
- **Environment Variables** — Never commit `.env` to version control; use `.env.example`
- **Admin Route Protection** — Filament panel at `/admin` accessible only to users with valid panel roles (Shield `HasPanelShield` trait enforces this)
- **Activity Logging** — All sensitive actions (approve/deny event, ban user, role change) recorded in activity log for audit trail

---

## 17. Directory Structure

```
eventra/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── SendEventReminders.php
│   │       └── CleanupExpiredEvents.php
│   ├── Events/                     -- Laravel events (not domain events!)
│   │   ├── EventApproved.php
│   │   ├── EventDenied.php
│   │   └── UserBanned.php
│   ├── Exceptions/
│   │   └── Handler.php
│   ├── Filament/                   -- Filament v4 panel classes
│   │   ├── Pages/
│   │   │   ├── Dashboard.php
│   │   │   ├── DatabaseManagement.php
│   │   │   ├── Reports.php
│   │   │   └── Settings.php
│   │   ├── Resources/
│   │   │   ├── EventResource/
│   │   │   ├── UserResource/
│   │   │   ├── CommentResource/
│   │   │   ├── CategoryResource/
│   │   │   ├── VenueResource/
│   │   │   └── ActivityLogResource/
│   │   └── Widgets/
│   │       ├── StatsOverviewWidget.php
│   │       ├── LatestPendingEventsWidget.php
│   │       ├── UserRegistrationsWidget.php
│   │       └── EventTrendChartWidget.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── EventController.php
│   │   │   ├── CommentController.php
│   │   │   ├── ReactionController.php
│   │   │   ├── CalendarController.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureUserIsNotBanned.php
│   │   │   └── EnsureUserIsNotRestricted.php
│   │   └── Requests/
│   │       ├── StoreEventRequest.php
│   │       └── StoreCommentRequest.php
│   ├── Livewire/                   -- Public-facing Livewire components
│   │   ├── CommentSection.php
│   │   ├── ReactionButton.php
│   │   ├── EventSearch.php
│   │   └── NotificationBell.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Event.php
│   │   ├── Comment.php
│   │   ├── Reaction.php
│   │   ├── Category.php
│   │   ├── Venue.php
│   │   └── EventAttendee.php
│   ├── Notifications/
│   │   ├── EventApprovedNotification.php
│   │   ├── EventDeniedNotification.php
│   │   ├── NewCommentNotification.php
│   │   └── EventReminderNotification.php
│   ├── Observers/
│   │   └── EventObserver.php
│   ├── Policies/
│   │   ├── EventPolicy.php
│   │   ├── CommentPolicy.php
│   │   └── UserPolicy.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   └── Filament/
│   │       └── AdminPanelProvider.php
│   └── Services/
│       ├── EventService.php
│       ├── CommentService.php
│       └── VenueConflictService.php
├── bootstrap/
├── config/
│   ├── filament.php
│   ├── filament-shield.php
│   ├── permission.php
│   └── activitylog.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RolesAndPermissionsSeeder.php
│       ├── CategorySeeder.php
│       ├── VenueSeeder.php
│       └── DemoEventSeeder.php
├── public/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   ├── calendar.js          -- FullCalendar initialization
│   │   └── splash.js            -- GSAP splash intro
│   └── views/
│       ├── components/          -- Blade components
│       │   ├── app-layout.blade.php
│       │   ├── event-card.blade.php
│       │   ├── comment.blade.php
│       │   └── pagination.blade.php
│       ├── emails/
│       ├── errors/              -- Custom error pages (400, 401, 403, 404, 419, 429, 500, 503)
│       ├── events/
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   └── create.blade.php
│       ├── calendar/
│       │   └── index.blade.php
│       ├── profile/
│       │   └── edit.blade.php
│       └── dashboard.blade.php
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
├── storage/
├── tests/
│   ├── Browser/                 -- Dusk tests
│   ├── Feature/
│   └── Unit/
├── .env.example
├── .pre-commit-config.yaml
├── .github/
│   └── workflows/
│       └── ci.yml
├── artisan
├── composer.json
├── package.json
├── phpstan.neon
├── pint.json
├── vite.config.js
└── project_overview.md          -- This document
```

---

## 18. Environment Configuration

### Required `.env` Variables

```env
# Application
APP_NAME="Eventra"
APP_ENV=local
APP_KEY=              # generated via php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Manila

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventra
DB_USERNAME=root
DB_PASSWORD=

# Cache & Session
CACHE_STORE=redis
SESSION_DRIVER=redis
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=false     # true in production

# Queue
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail (Mailpit for dev)
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@eventra.local"
MAIL_FROM_NAME="${APP_NAME}"

# Filesystem
FILESYSTEM_DISK=local

# Filament
FILAMENT_FILESYSTEM_DISK=public

# Telescope (dev only)
TELESCOPE_ENABLED=true
```

---

## 19. Deployment Notes

### Prerequisites (Production)

- PHP 8.3+ with extensions: `pdo_mysql`, `redis`, `gd`/`imagick`, `mbstring`, `xml`, `zip`, `bcmath`, `intl`
- MySQL 8.0+
- Redis 7.0+
- Node.js 20+ (for build step only)
- Composer 2.x
- Nginx or Caddy as web server

### Production Build Steps

```bash
# 1. Install PHP dependencies (no dev)
composer install --no-dev --optimize-autoloader

# 2. Install Node dependencies and build assets
npm ci && npm run build

# 3. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan icons:cache       # if using Blade icons package

# 4. Run migrations
php artisan migrate --force

# 5. Set up Filament Shield
php artisan shield:setup --fresh

# 6. Seed roles, default accounts, and sync super_admin permissions
php artisan db:seed --class=RolesAndPermissionsSeeder

# 7. Create super admin (optional helper command)
php artisan shield:super-admin --user=1

# 8. Link storage
php artisan storage:link

# 9. Restart queue workers
php artisan queue:restart

# 10. Clear all caches
php artisan optimize:clear && php artisan optimize
```

### Queue Worker (Supervisor)

```ini
[program:eventra-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/eventra/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/eventra-worker.log
```

---

## 20. Development Roadmap / Milestones

### Phase 1 — Foundation (Weeks 1–2)
- [ ] Initialize Laravel 12 project with MySQL
- [ ] Install and configure Filament v4
- [ ] Install Filament Shield v4 + Spatie Laravel Permission v6
- [ ] Set up database migrations for all core tables
- [ ] Configure roles, permissions, and seeders
- [ ] Set up Mailpit for local development
- [ ] Configure Laravel Pint, PHPStan, Pest, and pre-commit hooks
- [ ] Set up GitHub Actions CI/CD workflow
- [ ] Scaffold Vite + Tailwind CSS v4 frontend build pipeline

### Phase 2 — Authentication & User System (Week 3)
- [ ] Registration with email verification
- [ ] Login / Logout / Remember Me
- [ ] Password reset flow
- [ ] User profile page (public + edit)
- [ ] Avatar upload (Spatie Media Library)
- [ ] Filament User Management Resource (admin)
- [ ] Ban / Restrict user actions

### Phase 3 — Event System (Weeks 4–5)
- [ ] Event submission multi-step form
- [ ] Venue conflict detection service
- [ ] Event listing with filters, search, pagination
- [ ] Event detail page
- [ ] Approval / denial workflow (admin actions + email notifications)
- [ ] Filament Event Management Resource
- [ ] Featured events system

### Phase 4 — Interaction & Forum Features (Week 6)
- [ ] Threaded comments with Livewire
- [ ] Polymorphic reactions (like/love/heart/fire/clap/celebrate)
- [ ] Comment moderation (hide, delete) in admin
- [ ] Notification system (in-app + email)
- [ ] Event attendee registration

### Phase 5 — Calendar & Dashboard (Week 7)
- [ ] FullCalendar v6 integration
- [ ] Category color-coding on calendar
- [ ] User dashboard (stats, upcoming events, recent activity)
- [ ] Admin Filament dashboard with widgets and charts
- [ ] Activity log resource in admin panel

### Phase 6 — Admin Advanced Features (Week 8)
- [ ] Database Management custom Filament page
- [ ] Reports page with CSV export
- [ ] Settings page
- [ ] Laravel Telescope integration (dev)
- [ ] Laravel Backup integration

### Phase 7 — Design Polish & Animations (Week 9)
- [ ] GSAP splash intro screen
- [ ] Page transition animations
- [ ] All interaction animations (reactions, comments, toasts)
- [ ] Skeleton loaders
- [ ] Custom error pages (all HTTP codes)
- [ ] Full responsiveness pass across all breakpoints

### Phase 8 — Testing & QA (Week 10)
- [ ] Complete Pest unit tests (≥ 80% coverage)
- [ ] Complete Pest feature tests
- [ ] Laravel Dusk browser tests at 3 viewport sizes
- [ ] Accessibility audit (WCAG 2.1 AA target)
- [ ] Performance audit (Lighthouse score ≥ 90)
- [ ] Security review

### Phase 9 — Documentation & Release (Week 11)
- [ ] README.md with full setup instructions
- [ ] `.env.example` with all variables documented
- [ ] Contributing guide
- [ ] Code of Conduct
- [ ] License file (GPL-3.0)
- [ ] GitHub repository setup with topics/tags
- [ ] Initial release tag `v1.0.0`

---

## License

```
Eventra — Event Management System (EMS)
Copyright (C) 2025  [Author Name]

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <https://www.gnu.org/licenses/>.
```

---

*Document version: 1.0 · Last updated: April 2026 · Validated against Laravel 12 (released Feb 24, 2025), Filament v4 (stable Aug 12, 2025), Filament Shield v4 (supports Filament v4 stable), Spatie Laravel Permission v6, Pest v3, and Tailwind CSS v4.*
