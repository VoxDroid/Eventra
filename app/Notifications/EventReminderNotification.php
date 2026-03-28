<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Event $event) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reminder: '.$this->event->title.' is coming up!')
            ->line('Your event "'.$this->event->title.'" is starting in 24 hours.')
            ->line('Date: '.$this->event->start_date->format('M d, Y h:ia'))
            ->line('Venue: '.$this->event->venue->name)
            ->action('View Event Details', url('/events/'.$this->event->slug))
            ->line('We hope to see you there!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'title' => 'Event Reminder',
            'message' => 'The event "'.$this->event->title.'" starts in 24 hours.',
            'url' => '/events/'.$this->event->slug,
            'type' => 'info',
        ];
    }
}
