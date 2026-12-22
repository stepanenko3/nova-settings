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

    /**
     * Type fields are bound to "settings->name". Most Nova fields read them with data_get(), but some read
     * $model->{$attribute} directly (Repeater's JSON preset), which Eloquent answers with null for an
     * arrow key: the form then opened empty and saving it again erased the rows (#13). Read such keys
     * from the JSON column; writing them already works.
     *
     * @param mixed $key
     */
    public function getAttribute($key)
    {
        if (str_contains($key, '->')) {
            [$column, $path] = explode('->', $key, 2);

            return data_get(parent::getAttribute($column), str_replace('->', '.', $path));
        }

        return parent::getAttribute($key);
    }

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }
}
