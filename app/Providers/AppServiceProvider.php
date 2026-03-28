<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Event;
use App\Observers\CommentObserver;
use App\Observers\EventObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    #[\Override]
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Event::observe(EventObserver::class);
        Comment::observe(CommentObserver::class);
    }
}
