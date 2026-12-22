<?php

namespace Stepanenko3\NovaSettings\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Nova\Nova;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Activitylog\ActivitylogServiceProvider;
use Stepanenko3\NovaSettings\ToolServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Laravel Nova is not installed in tests: tests/Fixtures/nova-stub stands in
        // for the few Nova classes this package uses.
        Nova::flush();

        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [ActivitylogServiceProvider::class, ToolServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('cache.default', 'array');
        $app['config']->set('app.env', 'testing');
    }

    protected function defineDatabaseMigrations(): void
    {
        // The package's own migration is loaded by the provider; activity_log comes from
        // spatie/laravel-activitylog (one stub in 5.x, three in 4.x: "create" first).
        $stubs = glob(__DIR__ . '/../vendor/spatie/laravel-activitylog/database/migrations/*.php.stub');
        usort($stubs, fn ($a, $b) => [! str_contains($a, 'create_'), $a] <=> [! str_contains($b, 'create_'), $b]);

        foreach ($stubs as $stub) {
            // 5.x stubs return an anonymous class; 4.x stubs declare a named one (load it once).
            if (preg_match('/^class (\w+)/m', file_get_contents($stub), $match)) {
                class_exists($match[1], false) || require $stub;
                (new $match[1]())->up();
            } else {
                (require $stub)->up();
            }
        }
    }
}
