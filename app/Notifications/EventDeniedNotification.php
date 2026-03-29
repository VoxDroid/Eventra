<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventDeniedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected Event $event, protected string $reason) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Event Denied: '.$this->event->title)
            ->greeting('Hello!')
            ->line('Your event submission for "'.$this->event->title.'" has been denied.')
            ->line('Reason for denial:')
            ->line($this->reason)
            ->action('Modify Event', url('/admin/events/'.$this->event->id))
            ->line('Please feel free to reach out if you have any questions.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'title' => 'Event Denied',
            'message' => 'Your event "'.$this->event->title.'" has been denied. Reason: '.$this->reason,
            'url' => '/admin/events/'.$this->event->id,
            'type' => 'danger',
        ];
    }
}
