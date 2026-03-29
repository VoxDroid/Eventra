<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Notifications;

use App\Mail\CommentPostedMail;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Comment $comment) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): CommentPostedMail
    {
        return (new CommentPostedMail($this->comment))
            ->to($notifiable->email);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->comment->event_id,
            'comment_id' => $this->comment->id,
            'title' => 'New Comment',
            'message' => $this->comment->user->name.' commented on "'.$this->comment->event->title.'"',
            'url' => '/events/'.$this->comment->event->slug.'#comment-'.$this->comment->id,
            'type' => 'info',
        ];
    }
}
