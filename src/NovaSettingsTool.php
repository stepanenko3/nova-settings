<?php

namespace Stepanenko3\NovaSettings;

use Illuminate\Http\Request;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Tool;

class NovaSettingsTool extends Tool
{
    public function boot(): void
    {
        //
    }

    public function menu(
        Request $request,
    ) {
        return MenuSection::resource(config('nova-settings.resource'))
            ->icon('cog');
    }
}
