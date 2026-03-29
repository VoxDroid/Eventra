<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Listeners;

use App\Events\UserBanned;
use Illuminate\Support\Facades\DB;

class HandleBannedUser
{
    /**
     * Handle the event.
     */
    public function handle(UserBanned $event): void
    {
        // Clear user sessions
        DB::table('sessions')->where('user_id', $event->user->id)->delete();

        // Additional cleanup like cancelling pending events can be added here
    }
}
