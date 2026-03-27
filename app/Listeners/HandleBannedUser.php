<?php

namespace App\Listeners;

use App\Events\UserBanned;
use Illuminate\Contracts\Queue\ShouldQueue;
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
