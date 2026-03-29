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
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('morphTo relationship resolves to an Event when target_type = Event', function () {
    $event = Event::factory()->create();
    $reaction = Reaction::factory()->create([
        'target_type' => Event::class,
        'target_id' => $event->id,
    ]);

    expect($reaction->target->id)->toBe($event->id)
        ->and($reaction->target)->toBeInstanceOf(Event::class);
});

it('morphTo relationship resolves to a Comment when target_type = Comment', function () {
    $comment = Comment::factory()->create();
    $reaction = Reaction::factory()->create([
        'target_type' => Comment::class,
        'target_id' => $comment->id,
    ]);

    expect($reaction->target->id)->toBe($comment->id)
        ->and($reaction->target)->toBeInstanceOf(Comment::class);
});

it('belongsTo relationship to User resolves correctly', function () {
    $user = User::factory()->create();
    $reaction = Reaction::factory()->create(['user_id' => $user->id]);

    expect($reaction->user->id)->toBe($user->id)
        ->and($reaction->user)->toBeInstanceOf(User::class);
});

it('reaction type is either like, heart, or celebrate (enum validation at db level)', function () {
    $reaction = Reaction::factory()->create(['type' => 'like']);
    expect($reaction->type)->toBe('like');

    $reaction2 = Reaction::factory()->create(['type' => 'heart']);
    expect($reaction2->type)->toBe('heart');

    // We expect this to throw an exception because it violates the constraint
    $this->expectException(QueryException::class);
    Reaction::factory()->create(['type' => 'invalid_type']);
});
