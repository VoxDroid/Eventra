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

    public ?int $editingCommentId = null;

    public string $editingContent = '';

    public int $commentsPerPage = 5;

    protected $rules = [
        'content' => 'required|min:3|max:1000',
    ];

    public function postComment(): void
    {
        if (!Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        abort_unless(Auth::user()->isActive(), 403);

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
            $this->event->organizer?->notify(new NewCommentNotification($comment));
        }

        $this->dispatch('comment-posted');
    }

    public function postReply($parentId): void
    {
        if (!Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        abort_unless(Auth::user()->isActive(), 403);

        if (RateLimiter::tooManyAttempts('comments:'.Auth::id(), 10)) {
            $this->addError('replyContent', 'Too many replies. Please try again in a minute.');

            return;
        }

        $this->validate([
            'replyContent' => 'required|min:3|max:1000',
        ]);

        $parentComment = $this->event->comments()->findOrFail($parentId);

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
            $parentComment->user?->notify(new CommentReplyNotification($reply));
        }

        $this->dispatch('comment-posted');
    }

    public function deleteComment($id): void
    {
        if (!Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        abort_unless(Auth::user()->isActive(), 403);

        $comment = $this->event->comments()->findOrFail($id);

        if ($comment->user_id === Auth::id() || Auth::user()->hasRole('super_admin')) {
            $comment->delete();

            if ($this->editingCommentId === $comment->id) {
                $this->cancelEditing();
            }
        }

        $this->dispatch('comment-posted');
    }

    public function setReplyingTo($id): void
    {
        $this->replyingTo = $id;
    }

    public function startEditing(int $id): void
    {
        if (!Auth::check()) {
            $this->redirectRoute('login');

            return;
        }

        abort_unless(Auth::user()->isActive(), 403);

        $comment = $this->event->comments()->findOrFail($id);

        if ($comment->user_id !== Auth::id() && !Auth::user()->hasRole('super_admin')) {
            return;
        }

        $this->editingCommentId = $comment->id;
        $this->editingContent = $comment->content;
    }

    public function cancelEditing(): void
    {
        $this->editingCommentId = null;
        $this->editingContent = '';
    }

    public function saveEdit(): void
    {
        if (!Auth::check() || $this->editingCommentId === null) {
            return;
        }

        abort_unless(Auth::user()->isActive(), 403);

        $this->validate([
            'editingContent' => 'required|min:3|max:1000',
        ]);

        $comment = $this->event->comments()->findOrFail($this->editingCommentId);

        if ($comment->user_id !== Auth::id() && !Auth::user()->hasRole('super_admin')) {
            return;
        }

        $comment->update([
            'content' => $this->editingContent,
        ]);

        $this->cancelEditing();
        $this->dispatch('comment-posted');
    }

    public function loadMoreComments(): void
    {
        $this->commentsPerPage = \min($this->commentsPerPage + 5, 100);
    }

    public function render()
    {
        $topLevelCommentsQuery = $this->event->comments()->visible()->topLevel();
        $totalTopLevelComments = (clone $topLevelCommentsQuery)->count();

        $comments = $topLevelCommentsQuery
            ->with([
                'user',
                'replies' => fn ($query) => $query->visible()->with('user')->latest(),
            ])
            ->latest()
            ->take($this->commentsPerPage)
            ->get();

        return view('livewire.event-comments', [
            'comments' => $comments,
            'totalCommentsCount' => $this->event->comments()->visible()->count(),
            'hasMoreComments' => $totalTopLevelComments > $comments->count(),
        ]);
    }
}
