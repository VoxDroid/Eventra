<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationBell extends Component
{
    public $notifications = [];

    public $unreadCount = 0;

    public function refreshNotifications(): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $this->notifications = $user->unreadNotifications()->latest()->take(5)->get();
        $this->unreadCount = $user->unreadNotifications()->count();
    }

    public function mount(): void
    {
        $this->refreshNotifications();
    }

    public function markAsRead($id): void
    {
        if (!Auth::check()) {
            return;
        }

        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        $this->refreshNotifications();
    }

    public function markAllAsRead(): void
    {
        if (!Auth::check()) {
            return;
        }
        Auth::user()->unreadNotifications->markAsRead();
        $this->refreshNotifications();
    }

    public function render()
    {
        return view('livewire.notification-bell');
    }
}
