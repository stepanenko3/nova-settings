<?php

namespace Stepanenko3\NovaSettings\Models;

use Illuminate\Database\Eloquent\Model;
use Stepanenko3\NovaSettings\Events\SettingsDeleted;
use Stepanenko3\NovaSettings\Events\SettingsUpdated;
use Stepanenko3\NovaSettings\Models\Concerns\LogsSettingsActivity;

/**
 * @property int $id
 * @property null|string $slug
 * @property null|string $env
 * @property null|class-string $type
 * @property null|array $settings
 */
class Settings extends Model
{
    use LogsSettingsActivity;

    protected $fillable = [
        'slug',
        'env',
        'type',
        'settings',
    ];

    protected $dispatchesEvents = [
        'saved' => SettingsUpdated::class,
        'deleted' => SettingsDeleted::class,
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }
}
