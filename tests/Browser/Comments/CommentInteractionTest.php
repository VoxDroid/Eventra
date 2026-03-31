<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Comments;

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CommentInteractionTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_post_comment_adds_comment_without_reload(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($event, $user) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitFor('textarea');

            $browser->script("(function(){ const ta = document.querySelector('textarea[placeholder=\"Leave a thoughtful comment...\"]') || document.querySelector('textarea'); if(!ta) return; ta.value = 'Dusk posted comment'; ta.dispatchEvent(new Event('input', { bubbles: true })); const post = Array.from(document.querySelectorAll('button')).find(b => b.textContent && b.textContent.trim().includes('Post Discussion')); if(post) post.click(); })();");

            $browser->pause(800)
                ->waitForText('Dusk posted comment', 5)
                ->assertSee('Dusk posted comment');
        });
    }

    public function test_reply_to_comment_adds_reply(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);
        $author = User::factory()->create();
        $replier = User::factory()->create();

        $comment = Comment::factory()->create([
            'event_id' => $event->id,
            'user_id' => $author->id,
            'content' => 'Original comment for reply',
        ]);

        $this->browse(function (Browser $browser) use ($event, $replier, $comment) {
            $browser->loginAs($replier)
                ->visit(route('events.show', $event))
                ->waitFor("#comment-{$comment->id}");

            $browser->script("(function(){ const commentEl = document.querySelector('#comment-{$comment->id}'); if(!commentEl) return; const replyBtn = Array.from(commentEl.querySelectorAll('button')).find(b => b.textContent && b.textContent.trim().startsWith('Reply')); if(replyBtn) replyBtn.click(); })();");

            $browser->pause(500);

            $browser->script("(function(){ const commentEl = document.querySelector('#comment-{$comment->id}'); if(!commentEl) return; const ta = commentEl.querySelector('textarea[placeholder=\"Write a reply...\"]') || commentEl.querySelector('textarea'); if(!ta) return; ta.value = 'This is a reply via Dusk'; ta.dispatchEvent(new Event('input', { bubbles: true })); const post = Array.from(commentEl.querySelectorAll('button')).find(b => b.textContent && b.textContent.trim() === 'Post'); if(post) post.click(); })();");

            $browser->pause(800)
                ->waitForText('This is a reply via Dusk', 5)
                ->assertSee('This is a reply via Dusk');
        });
    }

    public function test_delete_own_comment_removes_it(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);
        $user = User::factory()->create();

        $comment = Comment::factory()->create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'content' => 'Comment to be deleted',
        ]);

        $this->browse(function (Browser $browser) use ($event, $user, $comment) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitFor("#comment-{$comment->id}");

            $browser->script("(function(){ const commentEl = document.querySelector('#comment-{$comment->id}'); if(!commentEl) return; const delBtn = Array.from(commentEl.querySelectorAll('button')).find(b => b.getAttribute && b.getAttribute('wire:click') && b.getAttribute('wire:click').includes('deleteComment')); if(delBtn) delBtn.click(); })();");

            $browser->pause(500)
                ->acceptDialog()
                ->pause(800)
                ->waitUntilMissing("#comment-{$comment->id}", 5)
                ->assertDontSee('Comment to be deleted');
        });
    }
}
