# Architecture Overview

## Domain Model

Eventra follows a core domain centered around **Events**, **Venues**, and **Users**.

### Core Entities

-   **User**: The central authentication and identity entity. Users can be organizers, attendees, or administrators.
-   **Event**: The primary resource. Events belong to a Category and are hosted at a Venue. They have a status (Pending, Approved, Denied, Cancelled).
-   **Venue**: Physical locations where events are held. Includes capacity and availability constraints.
-   **Category**: Classification for events (Arts, Tech, Sports, etc.), each with its own visual style and iconography.

### Interaction Layer

-   **Comment**: Threaded discussions on events, allowing user interaction and feedback.
-   **Reaction**: Polymorphic likes and dislikes for events and comments.
-   **EventAttendee**: Join model for users registering for events, including status and registration timestamps.

## Design Patterns & Layers

### Service Layer

To separate business logic from controllers and Livewire components, core operations are handled in `app/Services/`.

-   **EventService**: Handles event creation, approval, and management.
-   **VenueConflictService**: Implements overlapping time logic to detect venue double-booking.
-   **CommentService**: Manages the lifecycle of comments, including threading and moderation.

### Livewire Components

The frontend interactivity is powered by **Livewire v3**.

-   **EventSubmissionWizard**: A stateful, multi-step form for creating events with real-time validation and conflict warnings.
-   **CommentSection**: Manages threaded discussions with infinite scrolling and inline replies.
-   **ReactionButton**: A polymorphic reaction component used for both events and comments.
-   **NotificationBell**: Real-time notification center for users.

### Admin Panel (Filament)

The administration interface is built with **Filament v4**.

-   **Shield & Permission**: Role-based access control (RBAC) managed through `bezhanSalleh/filament-shield` and `spatie/laravel-permission`.
-   **Media Library**: Integrated with `spatie/laravel-medialibrary` for event banner and user avatar management.
-   **Custom Actions**: Specialized admin workflows for event approval, user banning, and system monitoring.

## Styling & Theme

-   **Tailwind CSS v4**: The foundation of the design system, utilizing the latest utility-first approach and a custom dark glassmorphic theme.
-   **GSAP (GreenSock)**: Used for high-end micro-animations and page transitions to ensure a premium user experience.
