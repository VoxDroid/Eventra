<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Notifications;

use App\Mail\ReplyPostedMail;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class CommentReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Comment $reply) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): ReplyPostedMail
    {
        return (new ReplyPostedMail($this->reply))
            ->to($notifiable->email);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->reply->event_id,
            'comment_id' => $this->reply->id,
            'title' => 'New Reply',
            'message' => $this->reply->user->name.' replied to your comment.',
            'url' => '/events/'.$this->reply->event->slug.'#comment-'.$this->reply->id,
            'type' => 'info',
        ];
    }
}
