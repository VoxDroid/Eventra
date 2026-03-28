<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Comment $comment) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Comment on your event: '.$this->comment->event->title)
            ->line($this->comment->user->name.' commented on your event.')
            ->line('"'.$this->comment->content.'"')
            ->action('View Comment', url('/events/'.$this->comment->event->slug.'#comment-'.$this->comment->id))
            ->line('Thank you for using Eventra!');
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
