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

- [ ] `UNIT` it generates a unique slug from the title on creation
- [ ] `UNIT` it appends `-2`, `-3`, etc. when a slug already exists
- [ ] `UNIT` `scopeApproved()` returns only events with `status = approved`
- [ ] `UNIT` `scopePending()` returns only events with `status = pending`
- [ ] `UNIT` `scopeDenied()` returns only events with `status = denied`
- [ ] `UNIT` `scopeFeatured()` returns only events with `is_featured = true`
- [ ] `UNIT` `scopeUpcoming()` returns only events with `start_datetime` in the future
- [ ] `UNIT` `scopeSearch('keyword')` returns events matching title or description
- [ ] `UNIT` `isFullyBooked()` returns `true` when attendee count equals `max_attendees`
- [ ] `UNIT` `isFullyBooked()` returns `false` when `max_attendees` is null (unlimited)
- [ ] `UNIT` `isFullyBooked()` returns `false` when attendee count is below `max_attendees`
- [ ] `UNIT` `getStatusColorAttribute()` returns correct color class for each status
- [ ] `UNIT` `getLikesCountAttribute()` returns correct count of like reactions
- [ ] `UNIT` `getDislikesCountAttribute()` returns correct count of dislike reactions
- [ ] `UNIT` soft-deleted event is excluded from default queries
- [ ] `UNIT` soft-deleted event is included when using `withTrashed()`
- [ ] `UNIT` `belongsTo` relationship to `User` resolves correctly
- [ ] `UNIT` `belongsTo` relationship to `Category` resolves correctly
- [ ] `UNIT` `belongsTo` relationship to `Venue` resolves correctly
- [ ] `UNIT` `hasMany` relationship to `Comment` resolves correctly
- [ ] `UNIT` `morphMany` relationship to `Reaction` resolves correctly

**File:** `tests/Unit/Models/UserTest.php`

- [ ] `UNIT` `isBanned()` returns `true` when status is `banned`
- [ ] `UNIT` `isBanned()` returns `false` when status is `active` or `restricted`
- [ ] `UNIT` `isRestricted()` returns `true` when status is `restricted`
- [ ] `UNIT` `isActive()` returns `true` when status is `active`
- [ ] `UNIT` `scopeActive()` returns only users with `status = active`
- [ ] `UNIT` `scopeBanned()` returns only users with `status = banned`
- [ ] `UNIT` `scopeRestricted()` returns only users with `status = restricted`
- [ ] `UNIT` soft-deleted user is excluded from default queries
- [ ] `UNIT` `hasMany` relationship to `Event` resolves correctly
- [ ] `UNIT` `hasMany` relationship to `Comment` resolves correctly
- [ ] `UNIT` user with `admin` role has the `admin` role (Spatie)
- [ ] `UNIT` user with `member` role does NOT have the `admin` role

**File:** `tests/Unit/Models/CommentTest.php`

- [ ] `UNIT` `scopeTopLevel()` returns only comments with `parent_id = null`
- [ ] `UNIT` `scopeVisible()` returns only comments with `is_hidden = false`
- [ ] `UNIT` `belongsTo` relationship to `Event` resolves correctly
- [ ] `UNIT` `belongsTo` relationship to `User` resolves correctly
- [ ] `UNIT` `belongsTo` self-referential parent relationship resolves correctly
- [ ] `UNIT` `hasMany` replies relationship returns child comments
- [ ] `UNIT` `morphMany` relationship to `Reaction` resolves correctly
- [ ] `UNIT` soft-deleted comment is excluded from default queries

**File:** `tests/Unit/Models/ReactionTest.php`

- [ ] `UNIT` `morphTo` relationship resolves to an `Event` when `reactable_type = Event`
- [ ] `UNIT` `morphTo` relationship resolves to a `Comment` when `reactable_type = Comment`
- [ ] `UNIT` `belongsTo` relationship to `User` resolves correctly
- [ ] `UNIT` reaction type is either `like` or `dislike` (enum validation at model level)

**File:** `tests/Unit/Models/VenueTest.php`

- [ ] `UNIT` `hasMany` relationship to `Event` resolves correctly
- [ ] `UNIT` `is_available` casts to boolean correctly

**File:** `tests/Unit/Models/CategoryTest.php`

- [ ] `UNIT` `hasMany` relationship to `Event` resolves correctly
- [ ] `UNIT` slug is unique per category

---

## 2. Unit Tests — Services

**File:** `tests/Unit/Services/VenueConflictServiceTest.php`

- [ ] `UNIT` `hasConflict()` returns `false` when no events exist at the venue
- [ ] `UNIT` `hasConflict()` returns `true` when an approved event fully overlaps the time slot
- [ ] `UNIT` `hasConflict()` returns `true` when a pending event partially overlaps (start inside requested window)
- [ ] `UNIT` `hasConflict()` returns `true` when a pending event partially overlaps (end inside requested window)
- [ ] `UNIT` `hasConflict()` returns `true` when an existing event completely contains the requested window
- [ ] `UNIT` `hasConflict()` returns `false` when an existing event ends exactly when the requested one starts (adjacent, no overlap)
- [ ] `UNIT` `hasConflict()` returns `false` when an existing event starts exactly when the requested one ends (adjacent, no overlap)
- [ ] `UNIT` `hasConflict()` excludes cancelled and denied events from conflict check
- [ ] `UNIT` `hasConflict()` excludes the event identified by `$excludeEventId` (self-exclusion for edits)
- [ ] `UNIT` `hasConflict()` returns `false` when the same venue is used for a different non-overlapping time on the same day

**File:** `tests/Unit/Services/EventServiceTest.php`

- [ ] `UNIT` `submit()` creates an event with `status = pending`
- [ ] `UNIT` `submit()` assigns the correct `user_id`
- [ ] `UNIT` `submit()` auto-generates a slug from the title
- [ ] `UNIT` `submit()` queues an `EventSubmittedNotification` to the user
- [ ] `UNIT` `approve()` sets `status = approved`
- [ ] `UNIT` `approve()` sets `approved_by` to the admin user's ID
- [ ] `UNIT` `approve()` sets `approved_at` to the current timestamp
- [ ] `UNIT` `approve()` dispatches the `EventApproved` Laravel event
- [ ] `UNIT` `approve()` queues `EventApprovedNotification` to the event organizer
- [ ] `UNIT` `deny()` sets `status = denied`
- [ ] `UNIT` `deny()` sets `denial_reason` to the provided string
- [ ] `UNIT` `deny()` dispatches the `EventDenied` Laravel event
- [ ] `UNIT` `deny()` queues `EventDeniedNotification` to the event organizer
- [ ] `UNIT` `cancel()` sets `status = cancelled`
- [ ] `UNIT` `generateSlug()` returns a URL-safe slug from a given title
- [ ] `UNIT` `generateSlug()` appends a number when the generated slug already exists

**File:** `tests/Unit/Services/CommentServiceTest.php`

- [ ] `UNIT` `post()` creates a comment linked to the correct event and user
- [ ] `UNIT` `post()` sets `parent_id = null` for top-level comments
- [ ] `UNIT` `post()` queues `NewCommentNotification` to the event owner (unless they are the commenter)
- [ ] `UNIT` `post()` does NOT send notification if the event owner is the commenter
- [ ] `UNIT` `reply()` creates a comment with the correct `parent_id`
- [ ] `UNIT` `reply()` queues `CommentReplyNotification` to the parent comment's author
- [ ] `UNIT` `reply()` does NOT send notification if the replier is the parent commenter
- [ ] `UNIT` `hide()` sets `is_hidden = true` and records `hidden_by` and `hidden_at`
- [ ] `UNIT` `delete()` soft-deletes the comment (does not hard-delete)

---

## 3. Unit Tests — Helpers & Utilities

**File:** `tests/Unit/Helpers/SlugGeneratorTest.php`

- [ ] `UNIT` generates slug: `"Hello World"` → `"hello-world"`
- [ ] `UNIT` strips special characters: `"Event! @ #2025"` → `"event-2025"` (or similar safe slug)
- [ ] `UNIT` handles Unicode: `"Fiësta Événement"` → ASCII-safe slug
- [ ] `UNIT` truncates very long titles to a maximum of 255 characters in slug form
- [ ] `UNIT` handles empty string input gracefully (returns a fallback slug or throws)

---

## 4. Feature Tests — Authentication

**File:** `tests/Feature/Auth/RegistrationTest.php`

- [ ] `FEAT` GET `/register` returns 200 for guests
- [ ] `FEAT` GET `/register` redirects to dashboard for authenticated users
- [ ] `FEAT` POST `/register` with valid data creates a new user in the database
- [ ] `FEAT` POST `/register` assigns the `member` role to the new user
- [ ] `FEAT` POST `/register` dispatches email verification notification
- [ ] `FEAT` POST `/register` redirects to email verification notice page
- [ ] `FEAT` POST `/register` with duplicate email returns validation error on `email`
- [ ] `FEAT` POST `/register` with duplicate username returns validation error on `username`
- [ ] `FEAT` POST `/register` with password mismatch returns validation error on `password`
- [ ] `FEAT` POST `/register` with password shorter than 8 characters returns validation error
- [ ] `FEAT` POST `/register` with missing required fields returns validation errors for each
- [ ] `FEAT` POST `/register` is rate-limited: 4th request within 1 minute returns 429

**File:** `tests/Feature/Auth/LoginTest.php`

- [ ] `FEAT` GET `/login` returns 200 for guests
- [ ] `FEAT` GET `/login` redirects to dashboard for authenticated users
- [ ] `FEAT` POST `/login` with valid credentials authenticates the user and redirects to dashboard
- [ ] `FEAT` POST `/login` with `remember_me` sets a long-lived remember cookie
- [ ] `FEAT` POST `/login` with invalid password returns auth error
- [ ] `FEAT` POST `/login` with non-existent email returns auth error
- [ ] `FEAT` POST `/login` for a banned user fails with specific "account banned" error message
- [ ] `FEAT` POST `/logout` invalidates the session and redirects to home
- [ ] `FEAT` POST `/login` is rate-limited: 6th request within 1 minute returns 429

**File:** `tests/Feature/Auth/EmailVerificationTest.php`

- [ ] `FEAT` GET `/email/verify` returns 200 for unverified authenticated users
- [ ] `FEAT` verified users are redirected when accessing `/email/verify`
- [ ] `FEAT` valid verification link verifies the user's email
- [ ] `FEAT` tampered verification link (invalid hash) returns 403
- [ ] `FEAT` POST `/email/verification-notification` resends verification email (queued)
- [ ] `FEAT` resend verification is rate-limited: 3rd request within 1 minute returns 429
- [ ] `FEAT` unverified user cannot access event submission routes (redirect to verify email)
- [ ] `FEAT` unverified user cannot post comments (redirect to verify email)

**File:** `tests/Feature/Auth/PasswordResetTest.php`

- [ ] `FEAT` GET `/forgot-password` returns 200 for guests
- [ ] `FEAT` POST `/forgot-password` with valid email queues password reset email
- [ ] `FEAT` POST `/forgot-password` with non-existent email returns no error (security: no user enumeration)
- [ ] `FEAT` GET `/reset-password/{token}` with valid token returns 200 with the reset form
- [ ] `FEAT` POST `/reset-password` with valid token and matching passwords resets the password
- [ ] `FEAT` POST `/reset-password` with invalid token returns error
- [ ] `FEAT` POST `/reset-password` with mismatched passwords returns validation error
- [ ] `FEAT` POST `/reset-password` with password shorter than 8 characters returns validation error
- [ ] `FEAT` after successful password reset, user can log in with the new password

---

## 5. Feature Tests — User Profile

**File:** `tests/Feature/Profile/PublicProfileTest.php`

- [ ] `FEAT` GET `/users/{username}` returns 200 for any visitor (guests and authenticated)
- [ ] `FEAT` GET `/users/{username}` for non-existent username returns 404
- [ ] `FEAT` response contains the user's name, username, and bio
- [ ] `FEAT` response lists the user's approved events (not pending or denied ones)
- [ ] `FEAT` response does NOT expose the user's email address to guests

**File:** `tests/Feature/Profile/EditProfileTest.php`

- [ ] `FEAT` GET `/profile/edit` requires authentication; guests are redirected to login
- [ ] `FEAT` GET `/profile/edit` returns 200 for authenticated users
- [ ] `FEAT` POST `/profile/update` with valid data updates name, username, and bio
- [ ] `FEAT` POST `/profile/update` with a username already taken by another user returns validation error
- [ ] `FEAT` POST `/profile/update` with own username (unchanged) succeeds
- [ ] `FEAT` POST `/profile/avatar` with a valid image uploads and sets the avatar
- [ ] `FEAT` POST `/profile/avatar` with a non-image file (e.g., `.pdf`) returns validation error
- [ ] `FEAT` POST `/profile/avatar` with a file larger than 2MB returns validation error
- [ ] `FEAT` POST `/profile/password` with correct current password and valid new password updates it
- [ ] `FEAT` POST `/profile/password` with incorrect current password returns validation error
- [ ] `FEAT` POST `/profile/password` with new password shorter than 8 characters returns validation error
- [ ] `FEAT` POST `/profile/email` with valid new email updates email and resets verification
- [ ] `FEAT` POST `/profile/email` with an email already taken by another user returns validation error

---

## 6. Feature Tests — Events (Public)

**File:** `tests/Feature/Events/EventListingTest.php`

- [ ] `FEAT` GET `/events` returns 200 for guests
- [ ] `FEAT` GET `/events` returns 200 for authenticated users
- [ ] `FEAT` response only contains approved events (not pending or denied)
- [ ] `FEAT` GET `/events?category={slug}` filters results to only that category
- [ ] `FEAT` GET `/events?q=keyword` returns events matching keyword in title
- [ ] `FEAT` GET `/events?q=keyword` returns events matching keyword in description
- [ ] `FEAT` GET `/events?from=2025-01-01&to=2025-01-31` filters by date range
- [ ] `FEAT` response uses cursor pagination (presence of `next_cursor` in pagination data)
- [ ] `FEAT` featured events appear at the top of the listing
- [ ] `FEAT` empty result set returns 200 with empty state (not 404)

**File:** `tests/Feature/Events/EventDetailTest.php`

- [ ] `FEAT` GET `/events/{slug}` returns 200 for an approved event visible to guests
- [ ] `FEAT` GET `/events/{slug}` returns 404 for a non-existent slug
- [ ] `FEAT` GET `/events/{slug}` returns 403 for a denied event when accessed by a guest
- [ ] `FEAT` GET `/events/{slug}` for a denied event returns 200 for the event owner
- [ ] `FEAT` GET `/events/{slug}` for a denied event returns 200 for an admin user
- [ ] `FEAT` GET `/events/{slug}` for a pending event returns 403 for guests
- [ ] `FEAT` response contains the event title, description, venue name, category name
- [ ] `FEAT` response contains the correct like and dislike counts

**File:** `tests/Feature/Events/EventSubmissionTest.php`

- [ ] `FEAT` GET `/events/create` requires authentication (guests redirected to login)
- [ ] `FEAT` GET `/events/create` requires email verification (unverified users redirected)
- [ ] `FEAT` GET `/events/create` returns 403 for banned users
- [ ] `FEAT` GET `/events/create` returns 403 for restricted users
- [ ] `FEAT` POST `/events` with all valid data creates event with `status = pending`
- [ ] `FEAT` POST `/events` sets the correct `user_id` on the created event
- [ ] `FEAT` POST `/events` queues event submission notification to the submitting user
- [ ] `FEAT` POST `/events` with missing required fields returns validation errors
- [ ] `FEAT` POST `/events` with `start_datetime` in the past returns validation error
- [ ] `FEAT` POST `/events` with `end_datetime` before `start_datetime` returns validation error
- [ ] `FEAT` POST `/events` with `venue_id` that does not exist returns validation error
- [ ] `FEAT` POST `/events` with a banner that is not an image returns validation error
- [ ] `FEAT` POST `/events` with a banner file larger than 10MB returns validation error

**File:** `tests/Feature/Events/EventApprovalTest.php`

- [ ] `FEAT` only users with `ApproveEvent` permission can access event approval action
- [ ] `FEAT` `EventService::approve()` called on a pending event changes its status to approved
- [ ] `FEAT` after approval, the event appears in the public event listing
- [ ] `FEAT` after approval, `approved_by` and `approved_at` are set correctly
- [ ] `FEAT` `EventService::deny()` called on a pending event changes its status to denied
- [ ] `FEAT` after denial, the event does NOT appear in the public event listing
- [ ] `FEAT` after denial, `denial_reason` is stored on the event record
- [ ] `FEAT` approving an already-approved event by calling the action again does not duplicate notifications
- [ ] `FEAT` a member user cannot call the approval service method (Policy check)

---

## 7. Feature Tests — Comments

**File:** `tests/Feature/Comments/CommentCreationTest.php`

- [ ] `FEAT` guests cannot post comments (redirected to login)
- [ ] `FEAT` unverified users cannot post comments (redirected to verify email)
- [ ] `FEAT` banned users cannot post comments (403)
- [ ] `FEAT` posting a valid comment creates a record in the `comments` table
- [ ] `FEAT` posting a comment sets the correct `event_id` and `user_id`
- [ ] `FEAT` posting a comment with `parent_id` creates a reply correctly
- [ ] `FEAT` posting a reply queues `CommentReplyNotification` to the parent commenter
- [ ] `FEAT` posting a comment queues `NewCommentNotification` to the event owner
- [ ] `FEAT` posting a comment with empty `body` returns validation error
- [ ] `FEAT` posting a comment with `body` shorter than 3 characters returns validation error
- [ ] `FEAT` posting a comment with `body` longer than 2000 characters returns validation error
- [ ] `FEAT` comment is rate-limited: 11th comment in 1 minute returns 429

**File:** `tests/Feature/Comments/CommentModerationTest.php`

- [ ] `FEAT` user can edit their own comment
- [ ] `FEAT` user can delete their own comment (soft delete)
- [ ] `FEAT` user cannot edit another user's comment (403)
- [ ] `FEAT` user cannot delete another user's comment (403)
- [ ] `FEAT` admin/moderator can hide any comment (`is_hidden` set to true)
- [ ] `FEAT` admin/moderator can soft-delete any comment
- [ ] `FEAT` hidden comment is not returned in the public comment listing
- [ ] `FEAT` hidden comment IS returned for admin requests
- [ ] `FEAT` soft-deleted comment is excluded from all public and admin comment listings by default

---

## 8. Feature Tests — Reactions

**File:** `tests/Feature/Reactions/ReactionTest.php`

- [ ] `FEAT` guests cannot react to events or comments (redirect to login)
- [ ] `FEAT` banned users cannot react (403)
- [ ] `FEAT` POST `/reactions` with `type=like` on an event creates a like reaction
- [ ] `FEAT` POST `/reactions` with `type=dislike` on an event creates a dislike reaction
- [ ] `FEAT` reacting with `type=like` when already liked removes the reaction (toggle off)
- [ ] `FEAT` reacting with `type=dislike` when already liked switches the reaction (toggle switch)
- [ ] `FEAT` there is only ever ONE reaction per user per reactable item (unique constraint enforced)
- [ ] `FEAT` like and dislike counts update correctly after each reaction action
- [ ] `FEAT` reactions work on comments (morphic — `reactable_type = Comment`)
- [ ] `FEAT` reactions work on events (morphic — `reactable_type = Event`)
- [ ] `FEAT` reaction is rate-limited: 31st reaction in 1 minute returns 429

---

## 9. Feature Tests — Attendees

**File:** `tests/Feature/Attendees/AttendeeTest.php`

- [ ] `FEAT` guests cannot register for events (redirect to login)
- [ ] `FEAT` authenticated user can register for an approved event
- [ ] `FEAT` registering creates an `EventAttendee` record with `status = registered`
- [ ] `FEAT` user can unregister from an event (record is deleted or set to `cancelled`)
- [ ] `FEAT` registering for an event that has reached `max_attendees` returns an error
- [ ] `FEAT` registering for an event with `max_attendees = null` always succeeds
- [ ] `FEAT` user cannot register for the same event twice (unique constraint)
- [ ] `FEAT` user cannot register for their own event (if business rule applies)
- [ ] `FEAT` registering for a denied or cancelled event is not allowed

---

## 10. Feature Tests — Notifications

**File:** `tests/Feature/Notifications/NotificationTest.php`

- [ ] `FEAT` `EventApprovedNotification` is queued when an event is approved
- [ ] `FEAT` `EventApprovedNotification` sends to the event organizer's email (via Mailpit/mail fake)
- [ ] `FEAT` `EventApprovedNotification` is stored in the `notifications` DB table for the organizer
- [ ] `FEAT` `EventDeniedNotification` is queued when an event is denied
- [ ] `FEAT` `EventDeniedNotification` email contains the `denial_reason`
- [ ] `FEAT` `NewCommentNotification` is queued when a comment is posted on a user's event
- [ ] `FEAT` `CommentReplyNotification` is queued when a reply is posted on a user's comment
- [ ] `FEAT` `EventReminderNotification` is queued for all attendees of an event starting in 24h
- [ ] `FEAT` `UserBannedNotification` is queued when a user is banned
- [ ] `FEAT` marking a notification as read sets `read_at` timestamp
- [ ] `FEAT` marking all notifications as read sets `read_at` on all unread notifications for the user
- [ ] `FEAT` self-notification is prevented (event owner commenting on their own event does NOT get NewCommentNotification)

---

## 11. Feature Tests — Calendar API

**File:** `tests/Feature/Calendar/CalendarApiTest.php`

- [ ] `FEAT` GET `/calendar` returns 200 for guests
- [ ] `FEAT` GET `/calendar/events` returns JSON with the correct structure (id, title, start, end, color, url)
- [ ] `FEAT` GET `/calendar/events?start=...&end=...` returns only events within the requested date range
- [ ] `FEAT` GET `/calendar/events` response contains only `approved` events for guest users
- [ ] `FEAT` GET `/calendar/events` for an authenticated user also includes their own `pending` events
- [ ] `FEAT` each event in the JSON has a `color` property matching its category's color
- [ ] `FEAT` each event in the JSON has a `url` property linking to the event detail page

---

## 12. Feature Tests — Dashboard

**File:** `tests/Feature/Dashboard/DashboardTest.php`

- [ ] `FEAT` GET `/dashboard` requires authentication (guests redirected to login)
- [ ] `FEAT` GET `/dashboard` requires email verification
- [ ] `FEAT` GET `/dashboard` returns 200 for authenticated, verified members
- [ ] `FEAT` response contains the authenticated user's pending events count
- [ ] `FEAT` response contains the authenticated user's upcoming registered events
- [ ] `FEAT` response contains recent notifications for the authenticated user

---

## 13. Feature Tests — Admin — Events

**File:** `tests/Feature/Admin/EventManagementTest.php`

- [ ] `FEAT` GET `/admin/events` is inaccessible to unauthenticated users (redirect to admin login)
- [ ] `FEAT` GET `/admin/events` is inaccessible to users with only `member` role (403)
- [ ] `FEAT` GET `/admin/events` returns 200 for users with `admin` role
- [ ] `FEAT` GET `/admin/events` returns 200 for `super_admin`
- [ ] `FEAT` event listing in admin shows all events regardless of status (pending, approved, denied)
- [ ] `FEAT` admin can filter events by status in the admin panel
- [ ] `FEAT` admin can search events by title in the admin panel
- [ ] `FEAT` admin can approve an event via the admin panel resource action
- [ ] `FEAT` admin can deny an event with a reason via the admin panel resource action
- [ ] `FEAT` admin can edit any event's details (including events they did not create)
- [ ] `FEAT` admin can toggle `is_featured` on any event
- [ ] `FEAT` admin can soft-delete an event
- [ ] `FEAT` admin can restore a soft-deleted event
- [ ] `FEAT` `moderator` role can view events but CANNOT approve/deny (no `ApproveEvent` permission)
- [ ] `FEAT` bulk approve action approves multiple selected events and sends notifications for each

---

## 14. Feature Tests — Admin — Users

**File:** `tests/Feature/Admin/UserManagementTest.php`

- [ ] `FEAT` GET `/admin/users` returns 200 for admin role
- [ ] `FEAT` admin can view a user's details (name, email, role, status)
- [ ] `FEAT` admin can change a user's role (e.g., promote member to event_organizer)
- [ ] `FEAT` admin can ban a user: sets `status = banned`, dispatches UserBanned event
- [ ] `FEAT` admin cannot ban another admin user (Policy check)
- [ ] `FEAT` banned user can be unbanned by admin: sets `status = active`
- [ ] `FEAT` admin can restrict a user: sets `status = restricted`
- [ ] `FEAT` restricted user can be unrestricted by admin
- [ ] `FEAT` admin can soft-delete a user
- [ ] `FEAT` `super_admin` can impersonate a regular user
- [ ] `FEAT` `admin` role CANNOT impersonate (no `impersonate()` policy)
- [ ] `FEAT` bulk ban action bans multiple users and dispatches events for each
- [ ] `FEAT` deleting a user soft-deletes (does not destroy the record)

---

## 15. Feature Tests — Admin — Comments

**File:** `tests/Feature/Admin/CommentModerationAdminTest.php`

- [ ] `FEAT` GET `/admin/comments` returns 200 for moderator role
- [ ] `FEAT` admin comment list shows all comments including hidden ones
- [ ] `FEAT` admin can hide a comment via the admin panel: sets `is_hidden = true`
- [ ] `FEAT` admin can unhide a comment: sets `is_hidden = false`
- [ ] `FEAT` admin can delete a comment (soft delete)
- [ ] `FEAT` bulk hide action hides multiple selected comments
- [ ] `FEAT` `member` role cannot access the admin comment resource

---

## 16. Feature Tests — Admin — Roles & Permissions

**File:** `tests/Feature/Admin/RolesPermissionsTest.php`

- [ ] `FEAT` GET `/admin/shield/roles` returns 200 for `super_admin`
- [ ] `FEAT` GET `/admin/shield/roles` returns 403 for `admin` role (only super_admin manages roles)
- [ ] `FEAT` `super_admin` can create a new role
- [ ] `FEAT` `super_admin` can assign permissions to a role
- [ ] `FEAT` `super_admin` can delete a role (with confirmation)
- [ ] `FEAT` assigning the `super_admin` role to a user grants full panel access
- [ ] `FEAT` revoking the `admin` role from a user removes their admin panel access
- [ ] `FEAT` permission cache is cleared after any role/permission modification

---

## 17. Feature Tests — Admin — Settings

**File:** `tests/Feature/Admin/SettingsTest.php`

- [ ] `FEAT` GET `/admin/settings` requires `ManageSettings` permission
- [ ] `FEAT` saving the setting "Allow Event Submissions = false" disables the event submission route
- [ ] `FEAT` when submissions are disabled, GET `/events/create` returns an appropriate error/notice
- [ ] `FEAT` saving "System Name" updates the setting in storage
- [ ] `FEAT` settings persist across requests (not lost on next page load)

---

## 18. Feature Tests — Middleware & Security

**File:** `tests/Feature/Security/MiddlewareTest.php`

- [ ] `FEAT` `EnsureUserIsNotBanned` — banned user attempting any authenticated route is logged out and redirected to login with error message
- [ ] `FEAT` `EnsureUserIsNotRestricted` — restricted user attempting to GET `/events/create` is blocked (403 or redirect with error)
- [ ] `FEAT` `EnsureUserIsNotRestricted` — restricted user can still browse events and view event details
- [ ] `FEAT` CSRF token validation — POST without CSRF token returns 419
- [ ] `FEAT` all POST routes require a valid CSRF token
- [ ] `FEAT` Filament admin routes require authentication; unauthenticated users are redirected to admin login
- [ ] `FEAT` Filament admin routes require the user to have an admin panel role; non-admin authenticated users get 403

**File:** `tests/Feature/Security/XssTest.php`

- [ ] `FEAT` submitting `<script>alert(1)</script>` as comment body — the stored body is the literal string (not executed) and is properly escaped in the view (check response HTML)
- [ ] `FEAT` submitting XSS payload as event title — rendered safely in event cards and detail page
- [ ] `FEAT` submitting XSS payload as username — rendered safely in profile and comments

**File:** `tests/Feature/Security/FileUploadTest.php`

- [ ] `FEAT` uploading a `.php` file as event banner returns 422 (validation rejects non-image MIME)
- [ ] `FEAT` uploading a `.exe` file as avatar returns 422
- [ ] `FEAT` uploading a valid `.jpg` file succeeds (for both banner and avatar)
- [ ] `FEAT` uploading a valid `.webp` file succeeds
- [ ] `FEAT` uploaded file is stored in the non-public disk (not directly web-accessible at a guessable path)

---

## 19. Feature Tests — Rate Limiting

**File:** `tests/Feature/Security/RateLimitingTest.php`

- [ ] `FEAT` login endpoint: 6th attempt within 1 minute returns HTTP 429
- [ ] `FEAT` registration endpoint: 4th attempt within 1 minute returns HTTP 429
- [ ] `FEAT` event submission: 4th submission within 60 minutes returns HTTP 429
- [ ] `FEAT` comment posting: 11th comment within 1 minute returns HTTP 429
- [ ] `FEAT` reaction endpoint: 31st reaction within 1 minute returns HTTP 429
- [ ] `FEAT` password reset request: 4th attempt within 1 minute returns HTTP 429
- [ ] `FEAT` after a rate limit period expires, the endpoint accepts requests again (test with `$this->travel(2)->minutes()`)

---

## 20. Feature Tests — Scheduled Commands

**File:** `tests/Feature/Commands/SendEventRemindersTest.php`

- [ ] `FEAT` running `php artisan app:send-event-reminders` dispatches notifications for all attendees of events starting within the next 24 hours
- [ ] `FEAT` reminder notifications are NOT sent for events starting more than 24 hours away
- [ ] `FEAT` reminder notifications are NOT sent for events that have already started
- [ ] `FEAT` reminder notifications are NOT sent for cancelled events
- [ ] `FEAT` each attendee receives exactly one reminder notification per command run

**File:** `tests/Feature/Commands/CleanupExpiredEventsTest.php`

- [ ] `FEAT` running `php artisan app:cleanup-expired-events` soft-deletes events whose `end_datetime` is more than 30 days ago
- [ ] `FEAT` events ending fewer than 30 days ago are NOT soft-deleted
- [ ] `FEAT` already soft-deleted events are not affected by the cleanup command
- [ ] `FEAT` the command logs a count of how many events were cleaned up

---

## 21. Browser Tests — Authentication (Dusk)

**File:** `tests/Browser/Auth/LoginTest.php`

- [ ] `DUSK` user can see the login form at `/login`
- [ ] `DUSK` user fills in valid credentials and is redirected to the dashboard
- [ ] `DUSK` user sees an error message when submitting invalid credentials
- [ ] `DUSK` "Remember Me" checkbox is present and functional
- [ ] `DUSK` clicking "Forgot Password?" navigates to the forgot password page
- [ ] `DUSK` clicking "Register" link navigates to the registration page

**File:** `tests/Browser/Auth/RegistrationTest.php`

- [ ] `DUSK` user can see the registration form at `/register`
- [ ] `DUSK` user fills in valid registration data and sees a success / email verification notice
- [ ] `DUSK` submitting the form with empty fields shows validation error messages (inline)
- [ ] `DUSK` submitting with mismatched passwords shows a password confirmation error
- [ ] `DUSK` submitting with a duplicate email shows a validation error on the email field
- [ ] `DUSK` submit button shows a loading state during form submission

---

## 22. Browser Tests — Event Browse & Detail (Dusk)

> Run at: 375px, 768px, 1280px viewports.

**File:** `tests/Browser/Events/EventBrowseTest.php`

- [ ] `DUSK` the events listing page loads and shows event cards
- [ ] `DUSK` clicking a category filter shows only events of that category
- [ ] `DUSK` typing in the search box filters the visible events
- [ ] `DUSK` clicking an event card navigates to the event detail page
- [ ] `DUSK` the "Load More" cursor pagination link loads the next batch of events
- [ ] `DUSK` featured events section is visible at the top of the listing

**File:** `tests/Browser/Events/EventDetailTest.php`

- [ ] `DUSK` event detail page shows banner, title, dates, venue, organizer
- [ ] `DUSK` the "Like" button is clickable for authenticated users and the count updates without full page reload
- [ ] `DUSK` the "Dislike" button is clickable and the count updates
- [ ] `DUSK` clicking "Like" when already liked removes the reaction (count decrements)
- [ ] `DUSK` the "Register" button for an event changes to "Unregister" after clicking (Livewire update)
- [ ] `DUSK` the comment section loads comments
- [ ] `DUSK` clicking "Reply" on a comment opens an inline reply form
- [ ] `DUSK` the "Share" button copies the event URL to clipboard (or shows a confirmation)
- [ ] `DUSK` guest users see a "Login to comment" prompt instead of the comment form

---

## 23. Browser Tests — Event Submission Wizard (Dusk)

**File:** `tests/Browser/Events/EventSubmitTest.php`

> Requires authenticated, verified, non-banned, non-restricted user.

- [ ] `DUSK` navigating to `/events/create` shows Step 1 of the submission wizard
- [ ] `DUSK` Step 1: filling in title, selecting a category, and writing a description enables the "Next" button
- [ ] `DUSK` Step 1: clicking "Next" without filling required fields shows validation errors (inline, no page reload)
- [ ] `DUSK` Step 1: clicking "Next" with valid data advances to Step 2
- [ ] `DUSK` Step 2: selecting a venue and valid dates with NO conflict shows no warning
- [ ] `DUSK` Step 2: selecting a venue and dates that CONFLICT with an existing event shows a conflict warning card
- [ ] `DUSK` Step 2: clicking "Back" returns to Step 1 with previously filled data intact
- [ ] `DUSK` Step 3: uploading a valid image shows a preview
- [ ] `DUSK` Step 4: shows a summary of all data entered in previous steps
- [ ] `DUSK` Step 4: clicking "Submit" sends the form and redirects to the dashboard with a success message
- [ ] `DUSK` after submission, the new event appears in the user's dashboard under "My Pending Events"
- [ ] `DUSK` submit button shows a spinner and is disabled during Livewire processing

---

## 24. Browser Tests — Comments & Reactions (Dusk)

**File:** `tests/Browser/Comments/CommentInteractionTest.php`

> Requires authenticated user.

- [ ] `DUSK` typing in the comment textarea and clicking "Post Comment" adds the comment to the list without page reload
- [ ] `DUSK` the new comment appears with a smooth fade-in animation
- [ ] `DUSK` clicking "Reply" on an existing comment opens an inline reply form under that comment
- [ ] `DUSK` posting a reply adds it under the parent comment indented
- [ ] `DUSK` clicking "Edit" on own comment replaces the comment text with an editable textarea
- [ ] `DUSK` saving an edit updates the displayed comment text
- [ ] `DUSK` clicking "Delete" on own comment removes it from the list (with confirmation prompt)
- [ ] `DUSK` clicking "Load More Comments" loads the next page of comments
- [ ] `DUSK` posting a comment updates the comment count displayed on the page

---

## 25. Browser Tests — Calendar (Dusk)

**File:** `tests/Browser/Calendar/CalendarViewTest.php`

- [ ] `DUSK` navigating to `/calendar` shows the FullCalendar interface
- [ ] `DUSK` at desktop width (1280px), the calendar defaults to month view
- [ ] `DUSK` at mobile width (375px), the calendar defaults to list/agenda view
- [ ] `DUSK` approved events appear on the calendar on their correct dates
- [ ] `DUSK` clicking on an event on the calendar opens a modal/popup with event info
- [ ] `DUSK` the modal contains the event title, date, and a "View Event" link
- [ ] `DUSK` clicking "View Event" navigates to the event detail page
- [ ] `DUSK` switching to "Week" view shows the weekly grid
- [ ] `DUSK` navigating to the next month using the calendar arrow shows next month's events
- [ ] `DUSK` the category legend is visible and shows category colors
- [ ] `DUSK` authenticated user's own pending events are visible on the calendar (in a different style)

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

---

## 27. Browser Tests — Admin Panel (Dusk)

**File:** `tests/Browser/Admin/DashboardTest.php`

- [ ] `DUSK` admin user navigating to `/admin` sees the Filament dashboard
- [ ] `DUSK` the dashboard shows stats overview widgets (user count, event count, pending count)
- [ ] `DUSK` the "Latest Pending Events" widget shows pending events with Approve/Deny buttons
- [ ] `DUSK` clicking "Approve" in the pending events widget approves the event and removes it from the widget
- [ ] `DUSK` clicking "Deny" opens a modal requiring a denial reason before confirming

**File:** `tests/Browser/Admin/EventApprovalTest.php`

- [ ] `DUSK` admin navigates to Events resource, sees all events with status badges
- [ ] `DUSK` filtering by "Pending" shows only pending events
- [ ] `DUSK` clicking "Approve" on a pending event shows confirmation and then changes status badge to Approved
- [ ] `DUSK` clicking "Deny" opens a modal; entering a reason and confirming changes badge to Denied
- [ ] `DUSK` the "View" slide-over shows full event details including description and venue

**File:** `tests/Browser/Admin/UserManagementTest.php`

- [ ] `DUSK` admin navigates to Users resource and sees the users list
- [ ] `DUSK` clicking "Ban" on a user shows a confirmation; confirming updates the user's status badge
- [ ] `DUSK` after banning a user, if that user tries to log in, they see an error message
- [ ] `DUSK` admin can change a user's role using the role selector in the edit form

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

- [ ] `DUSK` on first visit to the home page, the splash overlay element is present in the DOM and then removed after ~2 seconds
- [ ] `DUSK` on second visit (same session), the splash overlay is NOT rendered
- [ ] `DUSK` after clicking a Like button, the reaction count updates (Livewire) without full page reload
- [ ] `DUSK` after posting a comment, the new comment appears in the list (Livewire) without full page reload
- [ ] `DUSK` after clicking "Next" in the multi-step wizard, Step 1 content hides and Step 2 content appears without full page reload
- [ ] `DUSK` toasts/notifications appear and disappear (check for toast element in DOM then wait for its removal)
- [ ] `DUSK` loading spinner appears on the submit button during form submission
- [ ] `DUSK` navigating between pages does not trigger a full white flash (View Transitions API — check for smooth transition using `document.startViewTransition` availability)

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
