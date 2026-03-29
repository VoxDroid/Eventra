<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class CleanupExpiredEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cleanup-expired-events';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Soft-delete events that ended more than 30 days ago.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Starting cleanup of expired events...');

        $count = Event::where('end_date', '<', now()->subDays(30))
            ->delete();

        $this->info("Cleaned up {$count} events.");
    }
}
