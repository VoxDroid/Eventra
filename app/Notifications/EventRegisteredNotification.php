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

class EventRegisteredNotification extends Notification implements ShouldQueue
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
            ->subject('Registration Confirmed: '.$this->event->title)
            ->line('You have successfully registered for "'.$this->event->title.'".')
            ->line('Date: '.$this->event->start_date->format('M d, Y h:ia'))
            ->line('Venue: '.$this->event->venue->name)
            ->action('View Event Details', url('/events/'.$this->event->slug))
            ->line('We look forward to seeing you there!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'title' => 'Registration Confirmed',
            'message' => 'You are registered for "'.$this->event->title.'".',
            'url' => '/events/'.$this->event->slug,
            'type' => 'success',
        ];
    }
}
