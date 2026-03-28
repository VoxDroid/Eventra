<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Comment $reply) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Reply on your comment: '.$this->reply->event->title)
            ->line($this->reply->user->name.' replied to your comment on "'.$this->reply->event->title.'".')
            ->line('"'.$this->reply->content.'"')
            ->action('View Reply', url('/events/'.$this->reply->event->slug.'#comment-'.$this->reply->id))
            ->line('Thank you for using Eventra!');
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
