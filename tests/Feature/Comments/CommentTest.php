<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use App\Notifications\CommentReplyNotification;
use App\Notifications\NewCommentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->event = Event::factory()->create(['status' => 'approved']);

    // Create roles
    Role::firstOrCreate(['name' => 'super_admin']);
    Role::firstOrCreate(['name' => 'moderator']);
    Role::firstOrCreate(['name' => 'member']);
});

test('POST /events/{slug}/comments creates a comment', function () {
    Notification::fake();

    $response = actingAs($this->user)->post(route('events.comments.store', $this->event->slug), [
        'content' => 'This is a test comment.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('comments', [
        'event_id' => $this->event->id,
        'user_id' => $this->user->id,
        'content' => 'This is a test comment.',
    ]);

    Notification::assertSentTo($this->event->organizer, NewCommentNotification::class);
});

test('POST /events/{slug}/comments with parent_id creates a reply', function () {
    Notification::fake();
    $parentComment = Comment::factory()->create(['event_id' => $this->event->id]);

    $response = actingAs($this->user)->post(route('events.comments.store', $this->event->slug), [
        'content' => 'This is a reply.',
        'parent_id' => $parentComment->id,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('comments', [
        'event_id' => $this->event->id,
        'user_id' => $this->user->id,
        'parent_id' => $parentComment->id,
        'content' => 'This is a reply.',
    ]);

    Notification::assertSentTo($parentComment->user, CommentReplyNotification::class);
});

test('POST /events/{slug}/comments rejects parent_id from another event', function () {
    $otherEvent = Event::factory()->create(['status' => 'approved']);
    $otherEventComment = Comment::factory()->create([
        'event_id' => $otherEvent->id,
    ]);

    $response = actingAs($this->user)->post(route('events.comments.store', $this->event->slug), [
        'content' => 'Attempting cross-event reply.',
        'parent_id' => $otherEventComment->id,
    ]);

    $response->assertSessionHasErrors('parent_id');
    $this->assertDatabaseMissing('comments', [
        'event_id' => $this->event->id,
        'parent_id' => $otherEventComment->id,
        'content' => 'Attempting cross-event reply.',
    ]);
});

test('DELETE /comments/{id} soft-deletes comment for owner', function () {
    $comment = Comment::factory()->create(['user_id' => $this->user->id]);

    $response = actingAs($this->user)->delete(route('comments.destroy', $comment->id));

    $response->assertRedirect();
    $this->assertSoftDeleted('comments', ['id' => $comment->id]);
});

test('DELETE /comments/{id} returns 403 for non-owner', function () {
    $otherUser = User::factory()->create();
    $comment = Comment::factory()->create(['user_id' => $this->user->id]);

    $response = actingAs($otherUser)->delete(route('comments.destroy', $comment->id));

    $response->assertStatus(403);
    $this->assertDatabaseHas('comments', ['id' => $comment->id, 'deleted_at' => null]);
});

test('PATCH /comments/{id}/hide marks comment as hidden for moderator', function () {
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');
    $comment = Comment::factory()->create();

    $response = actingAs($moderator)->patch(route('comments.hide', $comment->id));

    $response->assertRedirect();
    $this->assertDatabaseHas('comments', [
        'id' => $comment->id,
        'is_hidden' => true,
        'hidden_by' => $moderator->id,
    ]);
});

test('PATCH /comments/{id}/hide returns 403 for member', function () {
    $comment = Comment::factory()->create();

    $response = actingAs($this->user)->patch(route('comments.hide', $comment->id));

    $response->assertStatus(403);
    $this->assertDatabaseHas('comments', [
        'id' => $comment->id,
        'is_hidden' => false,
    ]);
});

test('POST /events/{slug}/comments is throttled', function () {
    RateLimiter::clear('comments:'.$this->user->id);

    for ($i = 0; $i < 10; $i++) {
        actingAs($this->user)->post(route('events.comments.store', $this->event->slug), [
            'content' => 'Comment '.$i,
        ]);
    }

    $response = actingAs($this->user)->post(route('events.comments.store', $this->event->slug), [
        'content' => 'Throttled comment',
    ]);

    $response->assertStatus(429);
});
