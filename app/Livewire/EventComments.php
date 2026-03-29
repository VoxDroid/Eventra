<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Event;
use App\Notifications\CommentReplyNotification;
use App\Notifications\NewCommentNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class EventComments extends Component
{
    public Event $event;

    public $content;

    public $replyingTo;

    public $replyContent;

    protected $rules = [
        'content' => 'required|min:3|max:1000',
    ];

    public function postComment(): void
    {
        if (RateLimiter::tooManyAttempts('comments:'.Auth::id(), 10)) {
            $this->addError('content', 'Too many comments. Please try again in a minute.');

            return;
        }

        $this->validate();

        $comment = Comment::create([
            'event_id' => $this->event->id,
            'user_id' => Auth::id(),
            'content' => $this->content,
        ]);

        $this->content = '';

        RateLimiter::hit('comments:'.Auth::id());

        // Notify Event Organizer
        if ($this->event->user_id !== Auth::id()) {
            $this->event->organizer->notify(new NewCommentNotification($comment));
        }

        $this->dispatch('comment-posted');
    }

    public function postReply($parentId): void
    {
        if (RateLimiter::tooManyAttempts('comments:'.Auth::id(), 10)) {
            $this->addError('replyContent', 'Too many replies. Please try again in a minute.');

            return;
        }

        $this->validate([
            'replyContent' => 'required|min:3|max:1000',
        ]);

        $parentComment = Comment::findOrFail($parentId);

        $reply = Comment::create([
            'event_id' => $this->event->id,
            'user_id' => Auth::id(),
            'parent_id' => $parentId,
            'content' => $this->replyContent,
        ]);

        $this->replyContent = '';
        $this->replyingTo = null;

        RateLimiter::hit('comments:'.Auth::id());

        // Notify Parent Commenter
        if ($parentComment->user_id !== Auth::id()) {
            $parentComment->user->notify(new CommentReplyNotification($reply));
        }

        $this->dispatch('comment-posted');
    }

    public function deleteComment($id): void
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id === Auth::id() || Auth::user()->hasRole('super_admin')) {
            $comment->delete();
        }

        $this->dispatch('comment-posted');
    }

    public function setReplyingTo($id): void
    {
        $this->replyingTo = $id;
    }

    public function render()
    {
        return view('livewire.event-comments', [
            'comments' => $this->event->comments()
                ->whereNull('parent_id')
                ->with(['user', 'replies.user'])
                ->latest()
                ->get(),
        ]);
    }
}
