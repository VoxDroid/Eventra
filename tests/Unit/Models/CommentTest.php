<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Comment;
use App\Models\Event;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('scopeTopLevel() returns only comments with parent_id = null', function () {
    $parentComment = Comment::factory()->create(['parent_id' => null]);
    $replyComment = Comment::factory()->create(['parent_id' => $parentComment->id]);

    $comments = Comment::topLevel()->get();
    expect($comments)->toHaveCount(1)
        ->and($comments->first()->id)->toBe($parentComment->id);
});

it('scopeVisible() returns only comments with is_hidden = false', function () {
    $visibleComment = Comment::factory()->create(['is_hidden' => false]);
    $hiddenComment = Comment::factory()->create(['is_hidden' => true]);

    $comments = Comment::visible()->get();
    expect($comments)->toHaveCount(1)
        ->and($comments->first()->id)->toBe($visibleComment->id);
});

it('belongsTo relationship to Event resolves correctly', function () {
    $event = Event::factory()->create();
    $comment = Comment::factory()->create(['event_id' => $event->id]);

    expect($comment->event->id)->toBe($event->id)
        ->and($comment->event)->toBeInstanceOf(Event::class);
});

it('belongsTo relationship to User resolves correctly', function () {
    $user = User::factory()->create();
    $comment = Comment::factory()->create(['user_id' => $user->id]);

    expect($comment->user->id)->toBe($user->id)
        ->and($comment->user)->toBeInstanceOf(User::class);
});

it('belongsTo self-referential parent relationship resolves correctly', function () {
    $parent = Comment::factory()->create();
    $child = Comment::factory()->create(['parent_id' => $parent->id]);

    expect($child->parent->id)->toBe($parent->id)
        ->and($child->parent)->toBeInstanceOf(Comment::class);
});

it('hasMany replies relationship returns child comments', function () {
    $parent = Comment::factory()->create();
    Comment::factory()->count(2)->create(['parent_id' => $parent->id]);

    expect($parent->replies)->toHaveCount(2)
        ->and($parent->replies->first())->toBeInstanceOf(Comment::class);
});

it('morphMany relationship to Reaction resolves correctly', function () {
    $comment = Comment::factory()->create();
    Reaction::factory()->count(2)->create([
        'target_type' => Comment::class,
        'target_id' => $comment->id,
    ]);

    expect($comment->reactions)->toHaveCount(2)
        ->and($comment->reactions->first())->toBeInstanceOf(Reaction::class);
});

it('soft-deleted comment is excluded from default queries', function () {
    $comment = Comment::factory()->create();
    $comment->delete();

    expect(Comment::count())->toBe(0);
});
