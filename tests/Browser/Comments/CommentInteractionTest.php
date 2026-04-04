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

    public function test_new_comment_has_fade_in_animation_class(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($event, $user) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitFor('textarea')
                ->script("(function(){ const ta = document.querySelector('textarea[placeholder=\"Leave a thoughtful comment...\"]') || document.querySelector('textarea'); if(!ta) return; ta.value = 'Fade in class comment'; ta.dispatchEvent(new Event('input', { bubbles: true })); const post = Array.from(document.querySelectorAll('button')).find(b => b.textContent && b.textContent.trim().includes('Post Discussion')); if(post) post.click(); })();");

            $browser->pause(900)
                ->waitForText('Fade in class comment', 5);

            $result = $browser->script("(function(){ const node = Array.from(document.querySelectorAll('[id^=\"comment-\"]')).find(el => (el.innerText || '').includes('Fade in class comment')); return !!node && node.classList.contains('fade-in-up'); })();");

            $this->assertTrue((bool) ($result[0] ?? false));
        });
    }

    public function test_editing_own_comment_updates_text(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);
        $user = User::factory()->create();

        $comment = Comment::factory()->create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'content' => 'Comment to be edited',
        ]);

        $this->browse(function (Browser $browser) use ($event, $user, $comment) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitFor("#comment-{$comment->id}")
                ->waitFor("@edit-comment-{$comment->id}")
                ->click("@edit-comment-{$comment->id}")
                ->waitFor("@edit-comment-textarea-{$comment->id}");

            $browser->script("(function(){ const ta = document.querySelector('[dusk=\\\"edit-comment-textarea-{$comment->id}\\\"]'); if(!ta) return; ta.value = 'Edited via browser test'; ta.dispatchEvent(new Event('input', { bubbles: true })); })();");

            $browser->click("@save-comment-edit-{$comment->id}")
                ->pause(800)
                ->waitForText('Edited via browser test', 5)
                ->assertSee('Edited via browser test');
        });
    }

    public function test_load_more_comments_and_comment_count_are_visible(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);
        $user = User::factory()->create();
        $author = User::factory()->create();

        Comment::factory()->create([
            'event_id' => $event->id,
            'user_id' => $author->id,
            'content' => 'Oldest pagination comment',
        ]);

        Comment::factory()->count(6)->create([
            'event_id' => $event->id,
            'user_id' => $author->id,
        ]);

        $this->browse(function (Browser $browser) use ($event, $user) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitFor('@comment-count')
                ->assertSeeIn('@comment-count', '7 comments')
                ->assertDontSee('Oldest pagination comment')
                ->waitFor('@load-more-comments')
                ->click('@load-more-comments')
                ->pause(700)
                ->assertSee('Oldest pagination comment');
        });
    }
}
