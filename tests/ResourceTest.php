<?php

namespace Stepanenko3\NovaSettings\Tests;

use Illuminate\Http\Request;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\Panel;
use PHPUnit\Framework\Attributes\Test;
use Stepanenko3\NovaSettings\Models\Settings as SettingsModel;
use Stepanenko3\NovaSettings\NovaSettingsTool;
use Stepanenko3\NovaSettings\Resources\Settings;
use Stepanenko3\NovaSettings\Types\General;

class ResourceTest extends TestCase
{
    #[Test]
    public function the_resource_is_registered_with_the_configured_model(): void
    {
        $this->assertContains(Settings::class, Nova::$resources);
        $this->assertSame(SettingsModel::class, Settings::$model);
        $this->assertInstanceOf(SettingsModel::class, Settings::newModel());
    }

    #[Test]
    public function the_menu_links_to_the_configured_resource(): void
    {
        $menu = (new NovaSettingsTool())->menu(Request::create('/nova'));

        $this->assertInstanceOf(MenuSection::class, $menu);
        $this->assertSame(Settings::class, $menu->resource);
        $this->assertSame('cog', $menu->icon);
    }

    #[Test]
    public function the_type_fields_are_stored_inside_the_settings_column(): void
    {
        $resource = new Settings(new SettingsModel(['type' => General::class]));

        $fields = $resource->fields(Request::create('/'));
        $panel = collect($fields)->first(fn ($field) => $field instanceof Panel && $field->name === 'Tab');

        $attributes = collect($fields)->reject(fn ($field) => $field instanceof Panel)->pluck('attribute');
        $this->assertContains('settings->param_1', $attributes);
        $this->assertSame(['settings->param_4', 'settings->param_5', 'settings->param_6'], collect($panel->data)->pluck('attribute')->all());
        $this->assertFalse(collect($panel->data)->first()->showOnIndex);
    }

    #[Test]
    public function only_settings_types_are_instantiated(): void
    {
        $resource = new Settings(new SettingsModel(['type' => \stdClass::class]));

        $attributes = collect($resource->fields(Request::create('/')))->reject(fn ($field) => $field instanceof Panel)->pluck('attribute');

        $this->assertSame(['id', 'slug', 'env', 'type'], $attributes->all());
    }
}
