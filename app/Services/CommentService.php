<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Services;

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use App\Notifications\CommentReplyNotification;
use App\Notifications\NewCommentNotification;

class CommentService
{
    protected array $badWords = ['badword1', 'badword2', 'spam'];

    /**
     * Post a new top-level comment.
     */
    public function post(Event $event, User $user, string $content): Comment
    {
        $comment = Comment::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'content' => $content,
        ]);

        // Notify event organizer
        if ($event->organizer->id !== $user->id) {
            $event->organizer->notify(new NewCommentNotification($comment));
        }

        return $comment;
    }

    /**
     * Reply to an existing comment.
     */
    public function reply(Comment $parent, User $user, string $content): Comment
    {
        $comment = Comment::create([
            'event_id' => $parent->event_id,
            'user_id' => $user->id,
            'parent_id' => $parent->id,
            'content' => $content,
        ]);

        // Notify parent comment author
        if ($parent->user_id !== $user->id) {
            $parent->user->notify(new CommentReplyNotification($comment));
        }

        return $comment;
    }

    /**
     * Hide a comment (moderation).
     */
    public function hide(Comment $comment, User $admin): void
    {
        $comment->update([
            'is_hidden' => true,
            'hidden_by' => $admin->id,
            'hidden_at' => now(),
        ]);
    }

    /**
     * Delete a comment (soft-delete).
     */
    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    /**
     * Filter the content of a comment for inappropriate words.
     */
    public function filterContent(string $content): string
    {
        return str_ireplace($this->badWords, '****', $content);
    }
}
