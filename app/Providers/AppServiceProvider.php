<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Event::listen(Verified::class, function (Verified $event) {
            $user = $event->user;

            if ($user->role?->name === 'instructor') {
                $user->forceFill([
                    'email_verification_required' => false,
                ])->save();
            }
        });
    }
}
