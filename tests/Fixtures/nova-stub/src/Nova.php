<?php

namespace Laravel\Nova;

use Illuminate\Routing\RouteRegistrar;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Laravel\Nova\Events\ServingNova;

/**
 * Test-only stand-in for Laravel\Nova\Nova (only the methods packages call).
 */
class Nova
{
    /** @var array<int, Tool> */
    public static array $tools = [];

    /** @var array<string, string> */
    public static array $scripts = [];

    /** @var array<int, class-string<Resource>> */
    public static array $resources = [];

    public static array $jsonVariables = [];

    /** @var array<string, string> */
    public static array $styles = [];

    public static function tools(array $tools): static
    {
        static::$tools = array_merge(static::$tools, $tools);

        return new static();
    }

    public static function registeredTools(): array
    {
        return static::$tools;
    }

    public static function serving(callable $callback): void
    {
        Event::listen(ServingNova::class, $callback);
    }

    public static function provideToScript(array $variables): static
    {
        static::$jsonVariables = array_merge(static::$jsonVariables, $variables);

        return new static();
    }

    public static function translations(string|array $translations): static
    {
        return new static();
    }

    public static function script(string $name, string $path): static
    {
        static::$scripts[$name] = $path;

        return new static();
    }

    public static function style(string $name, string $path): static
    {
        static::$styles[$name] = $path;

        return new static();
    }

    public static function path(): string
    {
        return config('nova.path', '/nova');
    }

    public static function url(string $url = ''): string
    {
        return rtrim(static::path(), '/') . '/' . ltrim($url, '/');
    }

    public static function router(?array $middleware = null, ?string $prefix = null): RouteRegistrar
    {
        return Route::middleware($middleware ?? ['nova'])
            ->prefix(trim(static::path(), '/') . '/' . trim((string) $prefix, '/'));
    }

    public static function version(): string
    {
        return '5.99.0';
    }

    public static function __($key = null, $replace = [], $locale = null)
    {
        return __($key, $replace, $locale);
    }

    public static function resources(array $resources): static
    {
        static::$resources = array_unique(array_merge(static::$resources, $resources));

        return new static();
    }

    public static function flush(): void
    {
        static::$tools = static::$resources = static::$scripts = static::$styles = static::$jsonVariables = [];
    }
}
