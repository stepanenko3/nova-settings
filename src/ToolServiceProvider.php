<?php

namespace Stepanenko3\NovaSettings;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Nova;
use Stepanenko3\NovaSettings\Events\SettingsDeleted;
use Stepanenko3\NovaSettings\Events\SettingsUpdated;

class ToolServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->config();

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Publish data
        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'migrations');

        $this->app->booted(function (): void {
            $resource = config('nova-settings.resource');
            $resource::$model = config('nova-settings.model');

            Nova::resources([$resource]);
        });

        Event::listen(
            [
                SettingsUpdated::class,
                SettingsDeleted::class,
            ],
            function (SettingsUpdated | SettingsDeleted $event): void {
                // settings() keeps what it read in the cache and in the config of this process (#18).
                foreach (array_unique([$event->model->getOriginal('slug'), $event->model->slug]) as $slug) {
                    foreach (array_unique([$event->model->getOriginal('env'), $event->model->env]) as $env) {
                        Cache::forget('settings.' . $slug . '.' . $env);
                        Config::set('nova-settings.storage.' . $slug . '.' . $env, null);
                    }
                }
            },
        );
    }

    private function config(): void
    {
        if ($this->app->runningInConsole()) {
            // Publish config
            $this->publishes([
                __DIR__ . '/../config/' => config_path(),
            ], 'config');
        }

        $this->mergeConfigFrom(
            __DIR__ . '/../config/nova-settings.php',
            'nova-settings'
        );
    }
}
