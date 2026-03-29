<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Events\UserBanned;
use App\Livewire\EventComments;
use App\Livewire\NotificationBell;
use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use App\Notifications\CommentReplyNotification;
use App\Notifications\EventApprovedNotification;
use App\Notifications\EventDeniedNotification;
use App\Notifications\NewCommentNotification;
use App\Notifications\UserBannedNotification;
use App\Services\EventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('event approval triggers notification to organizer', function () {
    Notification::fake();
    $admin = User::factory()->create();
    $organizer = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $organizer->id, 'status' => 'pending']);

    $service = app(EventService::class);
    $service->approve($event, $admin);

    Notification::assertSentTo($organizer, EventApprovedNotification::class);
});

test('event denial triggers notification to organizer with reason', function () {
    Notification::fake();
    $organizer = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $organizer->id, 'status' => 'pending']);

    $service = app(EventService::class);
    $service->deny($event, 'Inappropriate content');

    Notification::assertSentTo($organizer, function (EventDeniedNotification $notification) {
        return $notification->reason === 'Inappropriate content';
    });
});

test('new comment triggers notification to event organizer', function () {
    Notification::fake();
    $organizer = User::factory()->create();
    $commenter = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $organizer->id, 'status' => 'approved']);

    Livewire::actingAs($commenter)
        ->test(EventComments::class, ['event' => $event])
        ->set('content', 'Great event!')
        ->call('postComment');

    Notification::assertSentTo($organizer, NewCommentNotification::class);
});

test('self-commenting does not trigger notification', function () {
    Notification::fake();
    $organizer = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $organizer->id, 'status' => 'approved']);

    Livewire::actingAs($organizer)
        ->test(EventComments::class, ['event' => $event])
        ->set('content', 'I am the organizer.')
        ->call('postComment');

    Notification::assertNothingSent();
});

test('reply triggers notification to parent commenter', function () {
    Notification::fake();
    $parentCommenter = User::factory()->create();
    $replier = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved']);
    $comment = Comment::factory()->create([
        'event_id' => $event->id,
        'user_id' => $parentCommenter->id,
    ]);

    Livewire::actingAs($replier)
        ->test(EventComments::class, ['event' => $event])
        ->set('replyContent', 'I agree!')
        ->call('postReply', $comment->id);

    Notification::assertSentTo($parentCommenter, CommentReplyNotification::class);
});

test('user can mark notifications as read', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create();

    // Create a notification
    $user->notify(new EventApprovedNotification($event));
    $notification = $user->unreadNotifications->first();

    $this->assertEquals(1, $user->unreadNotifications()->count());

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('markAsRead', $notification->id);

    $this->assertEquals(0, $user->unreadNotifications()->count());
});

test('user can mark all notifications as read', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create();

    $user->notify(new EventApprovedNotification($event));
    $user->notify(new NewCommentNotification(Comment::factory()->create(['event_id' => $event->id])));

    $this->assertEquals(2, $user->unreadNotifications()->count());

    Livewire::actingAs($user)
        ->test(NotificationBell::class)
        ->call('markAllAsRead');

    $this->assertEquals(0, $user->unreadNotifications()->count());
});

test('banning a user triggers UserBannedNotification', function () {
    Notification::fake();
    $user = User::factory()->create();

    event(new UserBanned($user, 'Spamming'));

    Notification::assertSentTo($user, function (UserBannedNotification $notification) {
        return $notification->reason === 'Spamming';
    });
});

test('notifications are stored in the database', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create();

    $user->notify(new EventApprovedNotification($event));

    $this->assertDatabaseHas('notifications', [
        'notifiable_id' => $user->id,
        'notifiable_type' => get_class($user),
        'type' => EventApprovedNotification::class,
    ]);
});

test('self-replying does not trigger notification', function () {
    Notification::fake();
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved']);
    $comment = Comment::factory()->create([
        'event_id' => $event->id,
        'user_id' => $user->id,
    ]);

    Livewire::actingAs($user)
        ->test(EventComments::class, ['event' => $event])
        ->set('replyContent', 'Replying to myself.')
        ->call('postReply', $comment->id);

    Notification::assertNothingSent();
});
