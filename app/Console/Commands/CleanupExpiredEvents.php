<?php

namespace App\Console\Commands;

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
        //
    }
}
