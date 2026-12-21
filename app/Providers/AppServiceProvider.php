<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Providers;

use App\Models\Comment;
use App\Models\Event;
use App\Observers\CommentObserver;
use App\Observers\EventObserver;
use App\Services\DatabaseProvisioner;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\Telescope;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Add SEOTools Alias for global usage in Blade
        $this->app->booting(function () {
            $loader = AliasLoader::getInstance();
            $loader->alias('SEOTools', SEOTools::class);
        });

        // Conditionally register Telescope for non-test environments
        if (!$this->app->environment('dusk', 'dusk.local', 'testing')) {
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->app['events']->listen(CommandStarting::class, function (CommandStarting $event): void {
                if (!\str_starts_with($event->command, 'migrate')) {
                    return;
                }

                app(DatabaseProvisioner::class)->ensureDefaultDatabaseExists();
            });
        }

        if ($this->app->environment('dusk', 'dusk.local', 'testing')) {
            if (\class_exists(Telescope::class)) {
                Telescope::stopRecording();
            }
        }

        Paginator::defaultView('components.pagination');

        RateLimiter::for('login', fn (Request $request) => app()->environment('dusk') ? Limit::none() : Limit::perMinute(15)->by($request->ip()));

        RateLimiter::for('registration', fn (Request $request) => app()->environment('dusk') ? Limit::none() : Limit::perMinute(3)->by($request->ip()));

        RateLimiter::for('submissions', fn (Request $request) => app()->environment('dusk') ? Limit::none() : Limit::perHour(20)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('comments', fn (Request $request) => app()->environment('dusk') ? Limit::none() : Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('reactions', fn (Request $request) => app()->environment('dusk') ? Limit::none() : Limit::perMinute(30)->by($request->user()?->id ?: $request->ip()));

        Schema::defaultStringLength(191);
        Event::observe(EventObserver::class);
        Comment::observe(CommentObserver::class);
    }
}
