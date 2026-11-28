<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\TelescopeServiceProvider;
use Sentry\State\Scope;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register the telescope service provider if the environment is local
        // and the telescope package is installed.
        if (
            $this->app->environment('local') &&
            class_exists(TelescopeServiceProvider::class)
        ) {
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // If the environment is local, prevent models from silently discarding
        // attributes that are not present in the database.
        Model::preventSilentlyDiscardingAttributes($this->app->environment('local'));
        \Sentry\configureScope(function (Scope $scope): void {
            $scope->setTag('page.locale', $this->app->getLocale());
        });
    }
}
