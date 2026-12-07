<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        app()->setLocale('lt');

        Blade::if('role', fn (string ...$roles): bool => auth()->user()?->hasRole(...$roles) ?? false);
    }
}
