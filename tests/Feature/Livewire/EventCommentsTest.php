<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventComments;
use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->event = Event::factory()->create(['status' => 'approved']);
});

test('it can post a comment', function () {
    Livewire::actingAs($this->user)
        ->test(EventComments::class, ['event' => $this->event])
        ->set('content', 'This is a test comment.')
        ->call('postComment')
        ->assertSet('content', '')
        ->assertSee('This is a test comment.');

    $this->assertDatabaseHas('comments', [
        'event_id' => $this->event->id,
        'user_id' => $this->user->id,
        'content' => 'This is a test comment.',
    ]);
});

test('it can reply to a comment', function () {
    $comment = Comment::factory()->create([
        'event_id' => $this->event->id,
        'user_id' => User::factory()->create()->id,
        'content' => 'Top level comment',
    ]);

    Livewire::actingAs($this->user)
        ->test(EventComments::class, ['event' => $this->event])
        ->set('replyContent', 'This is a reply.')
        ->call('postReply', $comment->id)
        ->assertSee('This is a reply.');

    $this->assertDatabaseHas('comments', [
        'event_id' => $this->event->id,
        'user_id' => $this->user->id,
        'parent_id' => $comment->id,
        'content' => 'This is a reply.',
    ]);
});

test('it filters inappropriate content', function () {
    // Note: The controller/service has filtering, but does the Livewire component?
    // Looking at EventComments.php, it doesn't seem to have explicit filtering logic in the class.
    // It might be in the model observer.
    Livewire::actingAs($this->user)
        ->test(EventComments::class, ['event' => $this->event])
        ->set('content', 'This contains spam.')
        ->call('postComment');

    $this->assertDatabaseHas('comments', [
        'event_id' => $this->event->id,
        'content' => 'This contains ****.', // Match the 4 stars from CommentService
    ]);
});
