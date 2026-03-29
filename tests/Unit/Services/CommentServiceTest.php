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
use App\Services\CommentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new CommentService;
    $this->user = User::factory()->create();
    $this->organizer = User::factory()->create();
    $this->event = Event::factory()->create(['user_id' => $this->organizer->id]);
});

it('post() creates a top-level comment and notifies organizer', function () {
    Notification::fake();
    $content = 'This is a great event!';

    $comment = $this->service->post($this->event, $this->user, $content);

    expect($comment)->toBeInstanceOf(Comment::class)
        ->and($comment->content)->toBe($content)
        ->and($comment->event_id)->toBe($this->event->id)
        ->and($comment->user_id)->toBe($this->user->id)
        ->and($comment->parent_id)->toBeNull();

    Notification::assertSentTo($this->organizer, NewCommentNotification::class);
});

it('post() filters inappropriate content', function () {
    $content = 'This contains a badword1 and some spam';

    $comment = $this->service->post($this->event, $this->user, $content);

    expect($comment->content)->toBe('This contains a **** and some ****');
});

it('reply() creates a nested comment and notifies parent author', function () {
    Notification::fake();
    $parent = Comment::factory()->create([
        'event_id' => $this->event->id,
        'user_id' => $this->organizer->id,
    ]);
    $content = 'Thanks for your interest!';

    $reply = $this->service->reply($parent, $this->user, $content);

    expect($reply)->toBeInstanceOf(Comment::class)
        ->and($reply->parent_id)->toBe($parent->id)
        ->and($reply->content)->toBe($content);

    Notification::assertSentTo($this->organizer, CommentReplyNotification::class);
});

it('hide() marks a comment as hidden and records moderator', function () {
    $admin = User::factory()->create();
    $comment = Comment::factory()->create();

    $this->service->hide($comment, $admin);

    expect($comment->fresh())
        ->is_hidden->toBeTrue()
        ->hidden_by->toBe($admin->id)
        ->hidden_at->not->toBeNull();
});

it('delete() soft-deletes a comment', function () {
    $comment = Comment::factory()->create();

    $this->service->delete($comment);

    expect(Comment::find($comment->id))->toBeNull();
    $this->assertSoftDeleted('comments', ['id' => $comment->id]);
});
