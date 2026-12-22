<?php

namespace Stepanenko3\NovaSettings\Models\Concerns;

use Spatie\Activitylog\LogOptions as LogOptionsV4;
use Spatie\Activitylog\Models\Concerns\LogsActivity as LogsActivityV5;
use Spatie\Activitylog\Support\LogOptions as LogOptionsV5;
use Spatie\Activitylog\Traits\LogsActivity as LogsActivityV4;

// spatie/laravel-activitylog 5 moved its classes (Traits\LogsActivity -> Models\Concerns\LogsActivity,
// LogOptions -> Support\LogOptions). This trait works with 4.x and 5.x.
if (trait_exists(LogsActivityV5::class)) {
    trait LogsSettingsActivity
    {
        use LogsActivityV5;

        public function getActivitylogOptions(): LogOptionsV5
        {
            return LogOptionsV5::defaults()
                ->logFillable()
                ->logOnlyDirty();
        }
    }
} else {
    trait LogsSettingsActivity
    {
        use LogsActivityV4;

        public function getActivitylogOptions(): LogOptionsV4
        {
            return LogOptionsV4::defaults()
                ->logFillable()
                ->logOnlyDirty();
        }
    }
}
