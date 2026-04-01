# Eventra (EMS) — Test Checklist
> Comprehensive test specification for all unit, feature, and browser (Dusk) tests.
> Framework: Pest v3 + Laravel Dusk v8. Target: ≥ 80% code coverage.

**Legend:**
- `[ ]` — Not written yet
- `[x]` — Written and passing
- `[!]` — Written but failing
- `UNIT` — `tests/Unit/` — pure logic, no HTTP, no DB (use mocks/fakes)
- `FEAT` — `tests/Feature/` — HTTP requests, real DB (SQLite in-memory), no browser
- `DUSK` — `tests/Browser/` — real browser (Chrome), real MySQL test DB

---

## TABLE OF CONTENTS

1. [Unit Tests — Models](#1-unit-tests--models)
2. [Unit Tests — Services](#2-unit-tests--services)
3. [Unit Tests — Helpers & Utilities](#3-unit-tests--helpers--utilities)
4. [Feature Tests — Authentication](#4-feature-tests--authentication)
5. [Feature Tests — User Profile](#5-feature-tests--user-profile)
6. [Feature Tests — Events (Public)](#6-feature-tests--events-public)
7. [Feature Tests — Comments](#7-feature-tests--comments)
8. [Feature Tests — Reactions](#8-feature-tests--reactions)
9. [Feature Tests — Attendees](#9-feature-tests--attendees)
10. [Feature Tests — Notifications](#10-feature-tests--notifications)
11. [Feature Tests — Calendar API](#11-feature-tests--calendar-api)
12. [Feature Tests — Dashboard](#12-feature-tests--dashboard)
13. [Feature Tests — Admin — Events](#13-feature-tests--admin--events)
14. [Feature Tests — Admin — Users](#14-feature-tests--admin--users)
15. [Feature Tests — Admin — Comments](#15-feature-tests--admin--comments)
16. [Feature Tests — Admin — Roles & Permissions](#16-feature-tests--admin--roles--permissions)
17. [Feature Tests — Admin — Settings](#17-feature-tests--admin--settings)
18. [Feature Tests — Middleware & Security](#18-feature-tests--middleware--security)
19. [Feature Tests — Rate Limiting](#19-feature-tests--rate-limiting)
20. [Feature Tests — Scheduled Commands](#20-feature-tests--scheduled-commands)
21. [Browser Tests — Authentication (Dusk)](#21-browser-tests--authentication-dusk)
22. [Browser Tests — Event Browse & Detail (Dusk)](#22-browser-tests--event-browse--detail-dusk)
23. [Browser Tests — Event Submission Wizard (Dusk)](#23-browser-tests--event-submission-wizard-dusk)
24. [Browser Tests — Comments & Reactions (Dusk)](#24-browser-tests--comments--reactions-dusk)
25. [Browser Tests — Calendar (Dusk)](#25-browser-tests--calendar-dusk)
26. [Browser Tests — User Profile (Dusk)](#26-browser-tests--user-profile-dusk)
27. [Browser Tests — Admin Panel (Dusk)](#27-browser-tests--admin-panel-dusk)
28. [Browser Tests — Responsiveness (Dusk)](#28-browser-tests--responsiveness-dusk)
29. [Browser Tests — Animations & Transitions (Dusk)](#29-browser-tests--animations--transitions-dusk)
30. [Browser Tests — Error Pages (Dusk)](#30-browser-tests--error-pages-dusk)

---

## 1. Unit Tests — Models

**File:** `tests/Unit/Models/EventTest.php`

- [x] `UNIT` it generates a unique slug from the title on creation
- [x] `UNIT` it appends `-2`, `-3`, etc. when a slug already exists
- [x] `UNIT` `scopeApproved()` returns only events with `status = approved`
- [x] `UNIT` `scopePending()` returns only events with `status = pending`
- [x] `UNIT` `scopeDenied()` returns only events with `status = denied`
- [x] `UNIT` `scopeFeatured()` returns only events with `is_featured = true`
- [x] `UNIT` `scopeUpcoming()` returns only events with `start_datetime` in the future
- [x] `UNIT` `scopeSearch('keyword')` returns events matching title or description
- [x] `UNIT` `isFullyBooked()` returns `true` when attendee count equals `max_attendees`
- [x] `UNIT` `isFullyBooked()` returns `false` when `max_attendees` is null (unlimited)
- [x] `UNIT` `isFullyBooked()` returns `false` when attendee count is below `max_attendees`
- [x] `UNIT` `getStatusColorAttribute()` returns correct color class for each status
- [x] `UNIT` `getLikesCountAttribute()` returns correct count of like reactions
- [x] `UNIT` `getDislikesCountAttribute()` returns correct count of dislike reactions
- [x] `UNIT` soft-deleted event is excluded from default queries
- [x] `UNIT` soft-deleted event is included when using `withTrashed()`
- [x] `UNIT` `belongsTo` relationship to `User` resolves correctly
- [x] `UNIT` `belongsTo` relationship to `Category` resolves correctly
- [x] `UNIT` `belongsTo` relationship to `Venue` resolves correctly
- [x] `UNIT` `hasMany` relationship to `Comment` resolves correctly
- [x] `UNIT` `morphMany` relationship to `Reaction` resolves correctly

**File:** `tests/Unit/Models/UserTest.php`

- [x] `UNIT` `isBanned()` returns `true` when status is `banned`
- [x] `UNIT` `isBanned()` returns `false` when status is `active` or `restricted`
- [x] `UNIT` `isRestricted()` returns `true` when status is `restricted`
- [x] `UNIT` `isActive()` returns `true` when status is `active`
- [x] `UNIT` `scopeActive()` returns only users with `status = active`
- [x] `UNIT` `scopeBanned()` returns only users with `status = banned`
- [x] `UNIT` `scopeRestricted()` returns only users with `status = restricted`
- [x] `UNIT` soft-deleted user is excluded from default queries
- [x] `UNIT` `hasMany` relationship to `Event` resolves correctly
- [x] `UNIT` `hasMany` relationship to `Comment` resolves correctly
- [x] `UNIT` user with `admin` role has the `admin` role (Spatie)
- [x] `UNIT` user with `member` role does NOT have the `admin` role

**File:** `tests/Unit/Models/CommentTest.php`

- [x] `UNIT` `scopeTopLevel()` returns only comments with `parent_id = null`
- [x] `UNIT` `scopeVisible()` returns only comments with `is_hidden = false`
- [x] `UNIT` `belongsTo` relationship to `Event` resolves correctly
- [x] `UNIT` `belongsTo` relationship to `User` resolves correctly
- [x] `UNIT` `belongsTo` self-referential parent relationship resolves correctly
- [x] `UNIT` `hasMany` replies relationship returns child comments
- [x] `UNIT` `morphMany` relationship to `Reaction` resolves correctly
- [x] `UNIT` soft-deleted comment is excluded from default queries

**File:** `tests/Unit/Models/ReactionTest.php`

- [x] `UNIT` `morphTo` relationship resolves to an `Event` when `reactable_type = Event`
- [x] `UNIT` `morphTo` relationship resolves to a `Comment` when `reactable_type = Comment`
- [x] `UNIT` `belongsTo` relationship to `User` resolves correctly
- [x] `UNIT` reaction type is either `like` or `dislike` (enum validation at model level)

**File:** `tests/Unit/Models/VenueTest.php`

- [x] `UNIT` `hasMany` relationship to `Event` resolves correctly
- [x] `UNIT` `is_available` casts to boolean correctly

**File:** `tests/Unit/Models/CategoryTest.php`

- [x] `UNIT` `hasMany` relationship to `Event` resolves correctly
- [x] `UNIT` slug is unique per category

---

## 2. Unit Tests — Services

**File:** `tests/Unit/Services/VenueConflictServiceTest.php`

- [x] `UNIT` `hasConflict()` returns `false` when no events exist at the venue
- [x] `UNIT` `hasConflict()` returns `true` when an approved event fully overlaps the time slot
- [x] `UNIT` `hasConflict()` returns `true` when a pending event partially overlaps (start inside requested window)
- [x] `UNIT` `hasConflict()` returns `true` when a pending event partially overlaps (end inside requested window)
- [x] `UNIT` `hasConflict()` returns `true` when an existing event completely contains the requested window
- [x] `UNIT` `hasConflict()` returns `false` when an existing event ends exactly when the requested one starts (adjacent, no overlap)
- [x] `UNIT` `hasConflict()` returns `false` when an existing event starts exactly when the requested one ends (adjacent, no overlap)
- [x] `UNIT` `hasConflict()` excludes cancelled and denied events from conflict check
- [x] `UNIT` `hasConflict()` excludes the event identified by `$excludeEventId` (self-exclusion for edits)
- [x] `UNIT` `hasConflict()` returns `false` when the same venue is used for a different non-overlapping time on the same day

**File:** `tests/Unit/Services/EventServiceTest.php`

- [x] `UNIT` `submit()` creates an event with `status = pending`
- [x] `UNIT` `submit()` assigns the correct `user_id`
- [x] `UNIT` `submit()` auto-generates a slug from the title
- [x] `UNIT` `submit()` queues an `EventSubmittedNotification` to the user
- [x] `UNIT` `approve()` sets `status = approved`
- [x] `UNIT` `approve()` sets `approved_by` to the admin user's ID
- [x] `UNIT` `approve()` sets `approved_at` to the current timestamp
- [x] `UNIT` `approve()` dispatches the `EventApproved` Laravel event
- [x] `UNIT` `approve()` queues `EventApprovedNotification` to the event organizer
- [x] `UNIT` `deny()` sets `status = denied`
- [x] `UNIT` `deny()` sets `denial_reason` to the provided string
- [x] `UNIT` `deny()` dispatches the `EventDenied` Laravel event
- [x] `UNIT` `deny()` queues `EventDeniedNotification` to the event organizer
- [x] `UNIT` `cancel()` sets `status = cancelled`
- [x] `UNIT` `generateSlug()` returns a URL-safe slug from a given title
- [x] `UNIT` `generateSlug()` appends a number when the generated slug already exists

**File:** `tests/Unit/Services/CommentServiceTest.php`

- [x] `UNIT` `post()` creates a comment linked to the correct event and user
- [x] `UNIT` `post()` sets `parent_id = null` for top-level comments
- [x] `UNIT` `post()` queues `NewCommentNotification` to the event owner (unless they are the commenter)
- [x] `UNIT` `post()` does NOT send notification if the event owner is the commenter
- [x] `UNIT` `reply()` creates a comment with the correct `parent_id`
- [x] `UNIT` `reply()` queues `CommentReplyNotification` to the parent comment's author
- [x] `UNIT` `reply()` does NOT send notification if the replier is the parent commenter
- [x] `UNIT` `hide()` sets `is_hidden = true` and records `hidden_by` and `hidden_at`
- [x] `UNIT` `delete()` soft-deletes the comment (does not hard-delete)

---

## 3. Unit Tests — Helpers & Utilities

**File:** `tests/Unit/Helpers/SlugGeneratorTest.php`

- [x] `UNIT` generates slug: `"Hello World"` → `"hello-world"`
- [x] `UNIT` strips special characters: `"Event! @ #2025"` → `"event-2025"` (or similar safe slug)
- [x] `UNIT` handles Unicode: `"Fiësta Événement"` → ASCII-safe slug
- [x] `UNIT` truncates very long titles to a maximum of 255 characters in slug form
- [x] `UNIT` handles empty string input gracefully (returns a fallback slug or throws)

---

## 4. Feature Tests — Authentication

**File:** `tests/Feature/Auth/RegistrationTest.php`

- [x] `FEAT` GET `/register` returns 200 for guests
- [x] `FEAT` GET `/register` redirects to dashboard for authenticated users
- [x] `FEAT` POST `/register` with valid data creates a new user in the database
- [x] `FEAT` POST `/register` assigns the `member` role to the new user
- [x] `FEAT` POST `/register` dispatches email verification notification
- [x] `FEAT` POST `/register` redirects to email verification notice page
- [x] `FEAT` POST `/register` with duplicate email returns validation error on `email`
- [x] `FEAT` POST `/register` with duplicate username returns validation error on `username`
- [x] `FEAT` POST `/register` with password mismatch returns validation error on `password`
- [x] `FEAT` POST `/register` with password shorter than 8 characters returns validation error
- [x] `FEAT` POST `/register` with missing required fields returns validation errors for each
- [x] `FEAT` POST `/register` is rate-limited: 4th request within 1 minute returns 429

**File:** `tests/Feature/Auth/LoginTest.php`

- [x] `FEAT` GET `/login` returns 200 for guests
- [x] `FEAT` GET `/login` redirects to dashboard for authenticated users
- [x] `FEAT` POST `/login` with valid credentials authenticates the user and redirects to dashboard
- [x] `FEAT` POST `/login` with `remember_me` sets a long-lived remember cookie
- [x] `FEAT` POST `/login` with invalid password returns auth error
- [x] `FEAT` POST `/login` with non-existent email returns auth error
- [x] `FEAT` POST `/login` for a banned user fails with specific "account banned" error message
- [x] `FEAT` POST `/logout` invalidates the session and redirects to home
- [x] `FEAT` POST `/login` is rate-limited: 6th request within 1 minute returns 429

**File:** `tests/Feature/Auth/EmailVerificationTest.php`

- [x] `FEAT` GET `/email/verify` returns 200 for unverified authenticated users
- [x] `FEAT` verified users are redirected when accessing `/email/verify`
- [x] `FEAT` valid verification link verifies the user's email
- [x] `FEAT` tampered verification link (invalid hash) returns 403
- [x] `FEAT` POST `/email/verification-notification` resends verification email (queued)
- [x] `FEAT` resend verification is rate-limited: 3rd request within 1 minute returns 429
- [x] `FEAT` unverified user cannot access event submission routes (redirect to verify email)
- [x] `FEAT` unverified user cannot post comments (redirect to verify email)

**File:** `tests/Feature/Auth/PasswordResetTest.php`

- [x] `FEAT` GET `/forgot-password` returns 200 for guests
- [x] `FEAT` POST `/forgot-password` with valid email queues password reset email
- [x] `FEAT` POST `/forgot-password` with non-existent email returns no error (security: no user enumeration)
- [x] `FEAT` GET `/reset-password/{token}` with valid token returns 200 with the reset form
- [x] `FEAT` POST `/reset-password` with valid token and matching passwords resets the password
- [x] `FEAT` POST `/reset-password` with invalid token returns error
- [x] `FEAT` POST `/reset-password` with mismatched passwords returns validation error
- [x] `FEAT` POST `/reset-password` with password shorter than 8 characters returns validation error
- [x] `FEAT` after successful password reset, user can log in with the new password

---

## 5. Feature Tests — User Profile

**File:** `tests/Feature/Profile/PublicProfileTest.php`

- [x] `FEAT` GET `/users/{username}` returns 200 for any visitor (guests and authenticated)
- [x] `FEAT` GET `/users/{username}` for non-existent username returns 404
- [x] `FEAT` response contains the user's name, username, and bio
- [x] `FEAT` response lists the user's approved events (not pending or denied ones)
- [x] `FEAT` response does NOT expose the user's email address to guests

**File:** `tests/Feature/Profile/EditProfileTest.php`

- [x] `FEAT` GET `/profile/edit` requires authentication; guests are redirected to login
- [x] `FEAT` GET `/profile/edit` returns 200 for authenticated users
- [x] `FEAT` POST `/profile/update` with valid data updates name, username, and bio
- [x] `FEAT` POST `/profile/update` with a username already taken by another user returns validation error
- [x] `FEAT` POST `/profile/update` with own username (unchanged) succeeds
- [x] `FEAT` POST `/profile/avatar` with a valid image uploads and sets the avatar
- [x] `FEAT` POST `/profile/avatar` with a non-image file (e.g., `.pdf`) returns validation error
- [x] `FEAT` POST `/profile/avatar` with a file larger than 2MB returns validation error
- [x] `FEAT` POST `/profile/password` with correct current password and valid new password updates it
- [x] `FEAT` POST `/profile/password` with incorrect current password returns validation error
- [x] `FEAT` POST `/profile/password` with new password shorter than 8 characters returns validation error
- [x] `FEAT` POST `/profile/email` with valid new email updates email and resets verification
- [x] `FEAT` POST `/profile/email` with an email already taken by another user returns validation error

---

## 6. Feature Tests — Events (Public)

**File:** `tests/Feature/Events/EventListingTest.php`

- [x] `FEAT` GET `/events` returns 200 for guests
- [x] `FEAT` GET `/events` returns only events with `status = approved`
- [x] `FEAT` GET `/events?category={id}` filters results correctly
- [x] `FEAT` GET `/events?q=keyword` searches title and description
- [x] `FEAT` featured events appear in the designated section
- [x] `FEAT` empty result set returns 200 with "no events found" message

**File:** `tests/Feature/Events/EventDetailTest.php`

- [x] `FEAT` GET `/events/{slug}` returns 200 for approved events
- [x] `FEAT` GET `/events/{slug}` returns 404 for non-existent events
- [x] `FEAT` GET `/events/{slug}` returns 404 for unapproved events (guests)
- [x] `FEAT` GET `/events/{slug}` returns 200 for unapproved events (owner or admin)
- [x] `FEAT` sidebar contains correct category, venue, and organizer details

**File:** `tests/Feature/Events/EventSubmissionTest.php`

- [x] `FEAT` GET `/events/create` requires authenticated and verified user
- [x] `FEAT` GET `/events/create` returns 403 for restricted users
- [x] `FEAT` GET `/events/{slug}/manage` returns 200 only for the event organizer
- [x] `FEAT` PATCH `/events/{slug}` updates event details (organizer only)
- [x] `FEAT` DELETE `/events/{slug}` sets event status to `cancelled` (organizer only)

**File:** `tests/Feature/Admin/EventApprovalTest.php`

- [x] `FEAT` admin can approve a pending event (status -> approved)
- [x] `FEAT` admin can deny a pending event with a reason (status -> denied)
- [x] `FEAT` approval/denial triggers organizer email notification

**File:** `tests/Feature/Livewire/EventSubmissionWizardTest.php`

- [x] `LIVEWIRE` wizard can navigate between steps with validation
- [x] `LIVEWIRE` wizard correctly handles venue conflict detection
- [x] `LIVEWIRE` final submission creates event with status = pending
- [x] `LIVEWIRE` image upload (banner) is handled and stored

---

**File:** `tests/Feature/Comments/CommentTest.php`

- [x] `FEAT` POST `/events/{slug}/comments` creates a comment linked to event and user
- [x] `FEAT` POST `/events/{slug}/comments` with `parent_id` creates a reply
- [x] `FEAT` DELETE `/comments/{id}` soft-deletes comment for owner
- [x] `FEAT` DELETE `/comments/{id}` returns 403 for non-owner
- [x] `FEAT` PATCH `/comments/{id}/hide` marks comment as hidden for moderator
- [x] `FEAT` PATCH `/comments/{id}/hide` returns 403 for member
- [x] `FEAT` comment posting is rate-limited (429 after 10 requests)

**File:** `tests/Feature/Reactions/ReactionTest.php`

- [x] `FEAT` POST `/events/{slug}/reactions` toggles a reaction (add/remove)
- [x] `FEAT` POST `/events/{slug}/reactions` handles different types (like, heart, etc.)
- [x] `FEAT` reaction endpoint is rate-limited (429 after 30 requests)

**File:** `tests/Feature/Security/XssTest.php`

- [x] `FEAT` XSS payload in event title is escaped when rendered
- [x] `FEAT` XSS payload in comment content is escaped when rendered
- [x] `FEAT` XSS payload in user bio is escaped on profile page

**File:** `tests/Feature/Security/FileUploadTest.php`

- [x] `FEAT` submitting a non-image file as event banner returns validation error
- [x] `FEAT` submitting an oversized image as event banner returns validation error
- [x] `FEAT` uploading a non-image file as user avatar returns validation error
- [x] `FEAT` uploading a valid image as user avatar succeeds

---

## 9. Feature Tests — Attendees

**File:** `tests/Feature/Attendees/AttendeeTest.php`

- [x] `FEAT` guests cannot register for events (redirect to login)
- [x] `FEAT` authenticated user can register for an approved event
- [x] `FEAT` registering creates an `EventAttendee` record with `status = registered`
- [x] `FEAT` user can unregister from an event (record is deleted or set to `cancelled`)
- [x] `FEAT` registering for an event that has reached `max_attendees` returns an error
- [x] `FEAT` registering for an event with `max_attendees = null` always succeeds
- [x] `FEAT` user cannot register for the same event twice (unique constraint)
- [x] `FEAT` user cannot register for their own event (if business rule applies)
- [x] `FEAT` registering for a denied or cancelled event is not allowed

---

## 10. Feature Tests — Notifications

**File:** `tests/Feature/Notifications/NotificationTest.php`

- [x] `FEAT` `EventApprovedNotification` is queued when an event is approved
- [x] `FEAT` `EventApprovedNotification` sends to the event organizer's email (via Mailpit/mail fake)
- [x] `FEAT` `EventApprovedNotification` is stored in the `notifications` DB table for the organizer
- [x] `FEAT` `EventDeniedNotification` is queued when an event is denied
- [x] `FEAT` `EventDeniedNotification` email contains the `denial_reason`
- [x] `FEAT` `NewCommentNotification` is queued when a comment is posted on a user's event
- [x] `FEAT` `CommentReplyNotification` is queued when a reply is posted on a user's comment
- [x] `FEAT` `EventReminderNotification` is queued for all attendees of an event starting in 24h
- [x] `FEAT` `UserBannedNotification` is queued when a user is banned
- [x] `FEAT` marking a notification as read sets `read_at` timestamp
- [x] `FEAT` marking all notifications as read sets `read_at` on all unread notifications for the user
- [x] `FEAT` self-notification is prevented (event owner commenting on their own event does NOT get NewCommentNotification)

---

## 11. Feature Tests — Calendar API

**File:** `tests/Feature/Calendar/CalendarApiTest.php`

- [x] `FEAT` GET `/calendar` returns 200 for guests
- [x] `FEAT` GET `/calendar/events` returns JSON with the correct structure (id, title, start, end, color, url)
- [x] `FEAT` GET `/calendar/events?start=...&end=...` returns only events within the requested date range
- [x] `FEAT` GET `/calendar/events` response contains only `approved` events for guest users
- [x] `FEAT` GET `/calendar/events` for an authenticated user also includes their own `pending` events
- [x] `FEAT` each event in the JSON has a `color` property matching its category's color
- [x] `FEAT` each event in the JSON has a `url` property linking to the event detail page

---

## 12. Feature Tests — Dashboard

**File:** `tests/Feature/Dashboard/DashboardTest.php`

- [x] `FEAT` GET `/dashboard` requires authentication (guests redirected to login)
- [x] `FEAT` GET `/dashboard` requires email verification
- [x] `FEAT` GET `/dashboard` returns 200 for authenticated, verified members
- [x] `FEAT` response contains the authenticated user's pending events count
- [x] `FEAT` response contains the authenticated user's upcoming registered events
- [x] `FEAT` response contains recent notifications for the authenticated user

---

## 13. Feature Tests — Admin — Events

**File:** `tests/Feature/Admin/EventManagementTest.php`

- [x] `FEAT` GET `/admin/events` is inaccessible to unauthenticated users (redirect to admin login)
- [x] `FEAT` GET `/admin/events` is inaccessible to users with only `member` role (403)
- [x] `FEAT` GET `/admin/events` returns 200 for users with `admin` role
- [x] `FEAT` GET `/admin/events` returns 200 for `super_admin`
- [x] `FEAT` event listing in admin shows all events regardless of status (pending, approved, denied)
- [x] `FEAT` admin can filter events by status in the admin panel
- [x] `FEAT` admin can search events by title in the admin panel
- [x] `FEAT` admin can approve an event via the admin panel resource action
- [x] `FEAT` admin can deny an event with a reason via the admin panel resource action
- [x] `FEAT` admin can edit any event's details (including events they did not create)
- [x] `FEAT` admin can toggle `is_featured` on any event
- [x] `FEAT` admin can soft-delete an event
- [x] `FEAT` admin can restore a soft-deleted event
- [x] `FEAT` `moderator` role can view events but CANNOT approve/deny (no `ApproveEvent` permission)
- [x] `FEAT` bulk approve action approves multiple selected events and sends notifications for each

---

## 14. Feature Tests — Admin — Users

**File:** `tests/Feature/Admin/UserManagementTest.php`

- [x] `FEAT` GET `/admin/users` returns 200 for admin role
- [x] `FEAT` admin can view a user's details (name, email, role, status)
- [x] `FEAT` admin can change a user's role (e.g., promote member to event_organizer)
- [x] `FEAT` admin can ban a user: sets `status = banned`, dispatches UserBanned event
- [x] `FEAT` admin cannot ban another admin user (Policy check)
- [x] `FEAT` banned user can be unbanned by admin: sets `status = active`
- [x] `FEAT` admin can restrict a user: sets `status = restricted`
- [x] `FEAT` restricted user can be unrestricted by admin
- [x] `FEAT` admin can soft-delete a user
- [x] `FEAT` `super_admin` can impersonate a regular user
- [x] `FEAT` `admin` role CANNOT impersonate (no `impersonate()` policy)
- [x] `FEAT` bulk ban action bans multiple users and dispatches events for each
- [x] `FEAT` deleting a user soft-deletes (does not destroy the record)

---

## 15. Feature Tests — Admin — Comments

**File:** `tests/Feature/Admin/CommentModerationAdminTest.php`

- [x] `FEAT` GET `/admin/comments` returns 200 for moderator role
- [x] `FEAT` admin comment list shows all comments including hidden ones
- [x] `FEAT` admin can hide a comment via the admin panel: sets `is_hidden = true`
- [x] `FEAT` admin can unhide a comment: sets `is_hidden = false`
- [x] `FEAT` admin can delete a comment (soft delete)
- [x] `FEAT` bulk hide action hides multiple selected comments
- [x] `FEAT` `member` role cannot access the admin comment resource

---

## 16. Feature Tests — Admin — Roles & Permissions

**File:** `tests/Feature/Admin/RolesPermissionsTest.php`

- [x] `FEAT` GET `/admin/shield/roles` returns 200 for `super_admin`
- [x] `FEAT` GET `/admin/shield/roles` returns 403 for `admin` role (only super_admin manages roles)
- [x] `FEAT` `super_admin` can create a new role
- [x] `FEAT` `super_admin` can assign permissions to a role
- [x] `FEAT` `super_admin` can delete a role (with confirmation)
- [x] `FEAT` assigning the `super_admin` role to a user grants full panel access
- [x] `FEAT` revoking the `admin` role from a user removes their admin panel access
- [x] `FEAT` permission cache is cleared after any role/permission modification

---

## 17. Feature Tests — Admin — Settings

**File:** `tests/Feature/Admin/SettingsTest.php`

- [x] `FEAT` GET `/admin/settings` requires `ManageSettings` permission
- [x] `FEAT` saving the setting "Allow Event Submissions = false" disables the event submission route
- [x] `FEAT` when submissions are disabled, GET `/events/create` returns an appropriate error/notice
- [x] `FEAT` saving "System Name" updates the setting in storage
- [x] `FEAT` settings persist across requests (not lost on next page load)

---

## 18. Feature Tests — Middleware & Security

**File:** `tests/Feature/Security/MiddlewareTest.php`

- [x] `FEAT` `EnsureUserIsNotBanned` — banned user attempting any authenticated route is logged out and redirected to login with error message
- [x] `FEAT` `EnsureUserIsNotRestricted` — restricted user attempting to GET `/events/create` is blocked (403 or redirect with error)
- [x] `FEAT` `EnsureUserIsNotRestricted` — restricted user can still browse events and view event details
- [x] `FEAT` CSRF token validation — POST without CSRF token returns 419
- [x] `FEAT` all POST routes require a valid CSRF token
- [x] `FEAT` Filament admin routes require authentication; unauthenticated users are redirected to admin login
- [x] `FEAT` Filament admin routes require the user to have an admin panel role; non-admin authenticated users get 403

**File:** `tests/Feature/Security/XssTest.php`

- [x] `FEAT` submitting `<script>alert(1)</script>` as comment body — the stored body is the literal string (not executed) and is properly escaped in the view (check response HTML)
- [x] `FEAT` submitting XSS payload as event title — rendered safely in event cards and detail page
- [x] `FEAT` submitting XSS payload as username — rendered safely in profile and comments

**File:** `tests/Feature/Security/FileUploadTest.php`

- [x] `FEAT` uploading a `.php` file as event banner returns 422 (validation rejects non-image MIME)
- [x] `FEAT` uploading a `.exe` file as avatar returns 422
- [x] `FEAT` uploading a valid `.jpg` file succeeds (for both banner and avatar)
- [x] `FEAT` uploading a valid `.webp` file succeeds
- [x] `FEAT` uploaded file is stored in the non-public disk (not directly web-accessible at a guessable path)

---

## 19. Feature Tests — Rate Limiting

**File:** `tests/Feature/Security/RateLimitingTest.php`

- [x] `FEAT` login endpoint: 6th attempt within 1 minute returns HTTP 429
- [x] `FEAT` registration endpoint: 4th attempt within 1 minute returns HTTP 429
- [x] `FEAT` event submission: 21st submission within 60 minutes returns HTTP 429
- [x] `FEAT` comment posting: 11th comment within 1 minute returns HTTP 429
- [x] `FEAT` reaction endpoint: 31st reaction within 1 minute returns HTTP 429
- [x] `FEAT` password reset request: 4th attempt within 1 minute returns HTTP 429
- [x] `FEAT` after a rate limit period expires, the endpoint accepts requests again (test with `$this->travel(2)->minutes()`)

---

## 20. Feature Tests — Scheduled Commands

**File:** `tests/Feature/Commands/SendEventRemindersTest.php`

- [x] `FEAT` running `php artisan app:send-event-reminders` dispatches notifications for all attendees of events starting within the next 24 hours
- [x] `FEAT` reminder notifications are NOT sent for events starting more than 24 hours away
- [x] `FEAT` reminder notifications are NOT sent for events that have already started
- [x] `FEAT` reminder notifications are NOT sent for cancelled events
- [x] `FEAT` each attendee receives exactly one reminder notification per command run

**File:** `tests/Feature/Commands/CleanupExpiredEventsTest.php`

- [x] `FEAT` running `php artisan app:cleanup-expired-events` soft-deletes events whose `end_datetime` is more than 30 days ago
- [x] `FEAT` events ending fewer than 30 days ago are NOT soft-deleted
- [x] `FEAT` already soft-deleted events are not affected by the cleanup command
- [x] `FEAT` the command logs a count of how many events were cleaned up

---

## 21. Browser Tests — Authentication (Dusk)

**File:** `tests/Browser/Auth/LoginTest.php`

- [x] `DUSK` user can see the login form at `/login`
- [x] `DUSK` user fills in valid credentials and is redirected to the dashboard (home)
- [x] `DUSK` user sees an error message when submitting invalid credentials
- [x] `DUSK` "Remember Me" checkbox is present and functional
- [x] `DUSK` clicking "Forgot Password?" navigates to the forgot password page
- [x] `DUSK` clicking "Register" link navigates to the registration page

**File:** `tests/Browser/Auth/RegistrationTest.php`

- [x] `DUSK` user can see the registration form at `/register`
- [x] `DUSK` user fills in valid registration data and sees a success / email verification notice (home redirect)
- [x] `DUSK` submitting the form with empty fields shows validation error messages (inline)
- [x] `DUSK` submitting with mismatched passwords shows a password confirmation error
- [x] `DUSK` submitting with a duplicate email shows a validation error on the email field
- [x] `DUSK` submit button shows a loading state (GSAP animation/disabled) during form submission

---

## 22. Browser Tests — Event Browse & Detail (Dusk)

> Run at: 375px, 768px, 1280px viewports.

**File:** `tests/Browser/Events/EventBrowseTest.php`

- [x] `DUSK` the events listing page loads and shows event cards
- [x] `DUSK` clicking a category filter shows only events of that category
- [x] `DUSK` typing in the search box filters the visible events
    - [x] `DUSK` clicking an event card navigates to the event detail page
    - [x] `DUSK` the "Load More" cursor pagination link loads the next batch of events
- [x] `DUSK` featured events section is visible at the top of the listing

**File:** `tests/Browser/Events/EventDetailTest.php`

- [ ] `DUSK` event detail page shows banner, title, dates, venue, organizer
- [x] `DUSK` the "Like" button is clickable for authenticated users and the count updates without full page reload
- [ ] `DUSK` the "Dislike" button is clickable and the count updates
 - [x] `DUSK` clicking "Like" when already liked removes the reaction (count decrements)
- [x] `DUSK` the "Register" button for an event changes to "Unregister" after clicking (Livewire update)
 - [x] `DUSK` the comment section loads comments
 - [x] `DUSK` clicking "Reply" on a comment opens an inline reply form
- [ ] `DUSK` the "Share" button copies the event URL to clipboard (or shows a confirmation)
- [x] `DUSK` guest users see a "Login to comment" prompt instead of the comment form

---

## 23. Browser Tests — Event Submission Wizard (Dusk)

**File:** `tests/Browser/Events/EventSubmitTest.php`

> Requires authenticated, verified, non-banned, non-restricted user.

- [x] `DUSK` navigating to `/events/create` shows Step 1 of the submission wizard
- [x] `DUSK` Step 1: filling in title, selecting a category, and writing a description enables the "Next" button
- [x] `DUSK` Step 1: clicking "Next" without filling required fields shows validation errors (inline, no page reload)
- [x] `DUSK` Step 1: clicking "Next" with valid data advances to Step 2
- [x] `DUSK` Step 2: selecting a venue and valid dates with NO conflict shows no warning
- [x] `DUSK` Step 2: selecting a venue and dates that CONFLICT with an existing event shows a conflict warning card
- [x] `DUSK` Step 2: clicking "Back" returns to Step 1 with previously filled data intact
- [x] `DUSK` Step 3: uploading a valid image shows a preview
- [x] `DUSK` Step 4: shows a summary of all data entered in previous steps
- [x] `DUSK` Step 4: clicking "Submit" sends the form and redirects to the dashboard with a success message
- [x] `DUSK` after submission, the new event appears in the user's dashboard under "My Pending Events"
- [x] `DUSK` submit button shows a spinner and is disabled during Livewire processing

---

## 24. Browser Tests — Comments & Reactions (Dusk)

**File:** `tests/Browser/Comments/CommentInteractionTest.php`

> Requires authenticated user.

 - [x] `DUSK` typing in the comment textarea and clicking "Post Comment" adds the comment to the list without page reload
 - [ ] `DUSK` the new comment appears with a smooth fade-in animation
 - [x] `DUSK` clicking "Reply" on an existing comment opens an inline reply form under that comment
 - [x] `DUSK` posting a reply adds it under the parent comment indented
 - [ ] `DUSK` clicking "Edit" on own comment replaces the comment text with an editable textarea
 - [ ] `DUSK` saving an edit updates the displayed comment text
 - [x] `DUSK` clicking "Delete" on own comment removes it from the list (with confirmation prompt)
 - [ ] `DUSK` clicking "Load More Comments" loads the next page of comments
 - [ ] `DUSK` posting a comment updates the comment count displayed on the page

---

## 25. Browser Tests — Calendar (Dusk)

**File:** `tests/Browser/Calendar/CalendarViewTest.php`
 - [x] `DUSK` navigating to `/calendar` shows the FullCalendar interface
- [x] `DUSK` at desktop width (1280px), the calendar defaults to month view
- [x] `DUSK` at mobile width (375px), the calendar defaults to list/agenda view
- [x] `DUSK` approved events appear on the calendar on their correct dates
- [x] `DUSK` clicking on an event on the calendar opens a modal/popup with event info
- [x] `DUSK` the modal contains the event title, date, and a "View Event" link
- [x] `DUSK` clicking "View Event" navigates to the event detail page
- [x] `DUSK` switching to "Week" view shows the weekly grid
- [x] `DUSK` navigating to the next month using the calendar arrow shows next month's events
- [x] `DUSK` the category legend is visible and shows category colors
- [x] `DUSK` authenticated user's own pending events are visible on the calendar (in a different style)

---

## 26. Browser Tests — User Profile (Dusk)

**File:** `tests/Browser/Profile/ProfileTest.php`

- [ ] `DUSK` visiting a user's public profile at `/users/{username}` shows their avatar, name, and bio
- [ ] `DUSK` the "Events" tab on the profile shows the user's approved events
- [ ] `DUSK` clicking on an event from the profile tab navigates to the event detail page
- [ ] `DUSK` navigating to `/profile/edit` shows the edit form (requires auth)
- [ ] `DUSK` updating the name and bio on the edit form saves successfully with a success toast
- [ ] `DUSK` uploading a new avatar shows a preview before submitting
- [ ] `DUSK` after saving the avatar, the new image appears in the navigation header

- [x] `DUSK` visiting a user's public profile at `/users/{username}` shows their avatar, name, and bio
- [x] `DUSK` the "Events" tab on the profile shows the user's approved events
- [x] `DUSK` clicking on an event from the profile tab navigates to the event detail page
- [x] `DUSK` navigating to `/profile/edit` shows the edit form (requires auth)
- [x] `DUSK` updating the name and bio on the edit form saves successfully with a success toast
- [x] `DUSK` uploading a new avatar shows a preview before submitting
- [x] `DUSK` after saving the avatar, the new image appears in the navigation header

---

## 27. Browser Tests — Admin Panel (Dusk)

-**File:** `tests/Browser/Admin/DashboardTest.php`

- [x] `DUSK` admin user navigating to `/admin` sees the Filament dashboard
- [ ] `DUSK` the dashboard shows stats overview widgets (user count, event count, pending count)
- [x] `DUSK` the "Latest Pending Events" widget shows pending events with Approve/Deny buttons
- [ ] `DUSK` clicking "Approve" in the pending events widget approves the event and removes it from the widget
- [ ] `DUSK` clicking "Deny" opens a modal requiring a denial reason before confirming

-**File:** `tests/Browser/Admin/EventApprovalTest.php`

- [x] `DUSK` admin navigates to Events resource, sees all events with status badges
- [x] `DUSK` filtering by "Pending" shows only pending events
- [x] `DUSK` clicking "Approve" on a pending event shows confirmation and then changes status badge to Approved
- [ ] `DUSK` clicking "Deny" opens a modal; entering a reason and confirming changes badge to Denied
- [ ] `DUSK` the "View" slide-over shows full event details including description and venue

-**File:** `tests/Browser/Admin/UserManagementTest.php`

- [x] `DUSK` admin navigates to Users resource and sees the users list
- [x] `DUSK` clicking "Ban" on a user shows a confirmation; confirming updates the user's status badge
- [ ] `DUSK` after banning a user, if that user tries to log in, they see an error message
- [x] `DUSK` admin can change a user's role using the role selector in the edit form

---

## 28. Browser Tests — Responsiveness (Dusk)

> These tests run the same page at different viewport sizes.

**File:** `tests/Browser/Responsiveness/ResponsivenessTest.php`

**At 375px (Mobile):**
- [ ] `DUSK` navigation shows a hamburger icon; clicking it opens the mobile drawer
- [ ] `DUSK` event listing shows 1 column of event cards
- [ ] `DUSK` calendar shows list/agenda view
- [ ] `DUSK` the multi-step form is full-width and all fields are accessible
- [ ] `DUSK` the admin panel sidebar is collapsed by default; hamburger toggles it

**At 768px (Tablet):**
- [ ] `DUSK` navigation shows top-bar links
- [ ] `DUSK` event listing shows 2 columns of event cards
- [ ] `DUSK` filter bar is visible inline (not collapsed into accordion)
- [ ] `DUSK` admin panel sidebar is visible

**At 1280px (Desktop):**
- [ ] `DUSK` event listing shows 3 columns of event cards
- [ ] `DUSK` calendar shows month view
- [ ] `DUSK` event detail page shows a two-column layout (content + sidebar)
- [ ] `DUSK` no horizontal scroll is present at any of the above viewports (check `document.body.scrollWidth <= window.innerWidth`)

---

## 29. Browser Tests — Animations & Transitions (Dusk)

**File:** `tests/Browser/UX/AnimationTest.php`

> Note: Tests here assert on CSS classes and element presence, not visual appearance.

- [x] `DUSK` on first visit to the home page, the splash overlay element is present in the DOM and then removed after ~2 seconds
- [x] `DUSK` on second visit (same session), the splash overlay is NOT rendered
- [x] `DUSK` after clicking a Like button, the reaction count updates (Livewire) without full page reload
- [x] `DUSK` after posting a comment, the new comment appears in the list (Livewire) without full page reload
- [x] `DUSK` after clicking "Next" in the multi-step wizard, Step 1 content hides and Step 2 content appears without full page reload
- [x] `DUSK` toasts/notifications appear and disappear (check for toast element in DOM then wait for its removal)
- [x] `DUSK` loading spinner appears on the submit button during form submission
- [x] `DUSK` navigating between pages does not trigger a full white flash (View Transitions API — check for smooth transition using `document.startViewTransition` availability)
 - [x] `DUSK` loading spinner appears on the submit button during form submission
 - [x] `DUSK` navigating between pages does not trigger a full white flash (View Transitions API — check for smooth transition using `document.startViewTransition` availability)

---

## 30. Browser Tests — Error Pages (Dusk)

**File:** `tests/Browser/Errors/ErrorPagesTest.php`

- [ ] `DUSK` navigating to a non-existent URL shows the custom 404 page with the Eventra logo
- [ ] `DUSK` the 404 page contains a "Back to Home" button that navigates to the home page
- [ ] `DUSK` visiting a route without authorization shows the custom 403 page (not a plain Filament error)
- [ ] `DUSK` the 403 page contains a "Back to Home" button
- [ ] `DUSK` submitting a form with an expired/missing CSRF token shows the custom 419 page
- [ ] `DUSK` all error pages display the HTTP status code in large text
- [ ] `DUSK` no error page displays any stack trace or raw PHP error message

 - [x] `DUSK` navigating to a non-existent URL shows the custom 404 page with the Eventra logo
 - [x] `DUSK` the 404 page contains a "Back to Home" button that navigates to the home page
 - [x] `DUSK` visiting a route without authorization shows the custom 403 page (not a plain Filament error)
 - [x] `DUSK` the 403 page contains a "Back to Home" button
 - [x] `DUSK` submitting a form with an expired/missing CSRF token shows the custom 419 page
 - [ ] `DUSK` all error pages display the HTTP status code in large text
 - [x] `DUSK` no error page displays any stack trace or raw PHP error message

---

## TEST EXECUTION COMMANDS

```bash
# Run ALL Pest tests (unit + feature) with coverage report
./vendor/bin/pest --coverage --min=80

# Run only unit tests (fast — no DB)
./vendor/bin/pest --testsuite=Unit

# Run only feature tests
./vendor/bin/pest --testsuite=Feature

# Run a specific test file
./vendor/bin/pest tests/Feature/Events/EventSubmissionTest.php

# Run a specific test by name/description
./vendor/bin/pest --filter="it creates an event with pending status"

# Run all Dusk browser tests
php artisan dusk

# Run a specific Dusk file
php artisan dusk tests/Browser/Events/EventSubmitTest.php

# Run Dusk at a specific viewport (custom DuskTestCase setup required)
php artisan dusk --filter="at mobile width"

# Generate HTML coverage report
./vendor/bin/pest --coverage-html=coverage-report

# Run tests in parallel (faster)
./vendor/bin/pest --parallel

# Type check with PHPStan before running tests
./vendor/bin/phpstan analyse && ./vendor/bin/pest
```

---

## TEST COUNTS SUMMARY

| Category | # Tests | Type |
|---|---|---|
| Model unit tests | 42 | UNIT |
| Service unit tests | 27 | UNIT |
| Helper unit tests | 5 | UNIT |
| Auth feature tests | 27 | FEAT |
| Profile feature tests | 15 | FEAT |
| Events feature tests | 22 | FEAT |
| Comments feature tests | 17 | FEAT |
| Reactions feature tests | 10 | FEAT |
| Attendees feature tests | 8 | FEAT |
| Notifications feature tests | 12 | FEAT |
| Calendar feature tests | 7 | FEAT |
| Dashboard feature tests | 6 | FEAT |
| Admin events feature tests | 16 | FEAT |
| Admin users feature tests | 13 | FEAT |
| Admin comments feature tests | 7 | FEAT |
| Admin roles/perms feature tests | 7 | FEAT |
| Admin settings feature tests | 5 | FEAT |
| Middleware & security tests | 15 | FEAT |
| Rate limiting tests | 7 | FEAT |
| Scheduled commands tests | 9 | FEAT |
| Auth browser tests | 12 | DUSK |
| Event browse & detail browser tests | 15 | DUSK |
| Event submission wizard browser tests | 11 | DUSK |
| Comments & reactions browser tests | 9 | DUSK |
| Calendar browser tests | 11 | DUSK |
| Profile browser tests | 7 | DUSK |
| Admin panel browser tests | 11 | DUSK |
| Responsiveness browser tests | 12 | DUSK |
| Animations & transitions browser tests | 9 | DUSK |
| Error pages browser tests | 7 | DUSK |
| **TOTAL** | **367** | |

---

## PEST CONFIGURATION REFERENCE

**`phpunit.xml` / `Pest.php` setup:**

```php
// tests/Pest.php
uses(Tests\TestCase::class)->in('Feature');
uses(Tests\TestCase::class)->in('Unit');

// Shared helpers available in all tests:
function actingAsAdmin(): User {
    $user = User::factory()->create();
    $user->assignRole('admin');
    return $user;
}

function actingAsSuperAdmin(): User {
    $user = User::factory()->create();
    $user->assignRole('super_admin');
    return $user;
}

function actingAsMember(): User {
    $user = User::factory()->create();
    $user->assignRole('member');
    return $user;
}
```

**`tests/TestCase.php` setup:**

```php
abstract class TestCase extends BaseTestCase {
    use RefreshDatabase;  // Resets DB between each test (in-memory SQLite)
    use WithFaker;

    protected function setUp(): void {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class); // Roles available in every test
    }
}
```

**Dusk `DuskTestCase.php` setup:**

```php
// Configure viewport sizes as class constants or helper methods
protected function resizeTo(int $width, int $height): void {
    $this->browse(function (Browser $browser) use ($width, $height) {
        $browser->resize($width, $height);
    });
}
```

---

*Test Checklist version: 1.0 · Project: Eventra (EMS) · Total test cases: 367*
*All tests must pass before any production release. Maintain ≥ 80% code coverage at all times.*
