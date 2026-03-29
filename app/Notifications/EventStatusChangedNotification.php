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

class EventStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Event $event,
        protected string $status,
        protected ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = ucfirst($this->status);

        $message = (new MailMessage)
            ->subject("Event Status Updated: {$this->event->title}")
            ->line("The status of your event \"{$this->event->title}\" has been updated to: **{$statusLabel}**.");

        if ($this->reason) {
            $message->line("Reason: {$this->reason}");
        }

        $message->action('View Event', url("/events/{$this->event->slug}"))
            ->line('Thank you for using Eventra!');

        return $message;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event_id' => $this->event->id,
            'status' => $this->status,
            'title' => 'Event Status Updated',
            'message' => "Your event \"{$this->event->title}\" is now {$this->status}.",
            'reason' => $this->reason,
            'url' => "/events/{$this->event->slug}",
            'type' => $this->status === 'approved' ? 'success' : ($this->status === 'denied' ? 'danger' : 'warning'),
        ];
    }
}
