<?php

namespace App\Providers;

use App\Models\Attendee;
use App\Observers\AttendeeObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Attendee::observe(AttendeeObserver::class);
    }
}
