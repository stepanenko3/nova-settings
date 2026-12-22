<?php

namespace Stepanenko3\NovaSettings\Tests;

use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Stepanenko3\NovaSettings\Models\Settings;
use Stepanenko3\NovaSettings\Types\General;

class SettingsHelperTest extends TestCase
{
    #[Test]
    public function it_returns_the_whole_section_as_an_array(): void
    {
        // #15: settings('section') must return the array, not fail on a string return type.
        $this->store('test', ['test_value' => 'Hello', 'nested' => ['a' => 1]]);

        $this->assertSame(['test_value' => 'Hello', 'nested' => ['a' => 1]], settings('test'));
        $this->assertSame('Hello', settings('test', 'test_value'));
        $this->assertSame(1, settings('test', 'nested.a'));
        $this->assertSame(1, settings('test', 'nested->a'));
        $this->assertSame([], settings('missing'));
    }

    #[Test]
    public function arrow_keys_read_from_the_settings_column(): void
    {
        // #13: Nova's Repeater reads $model->{'settings->links'}; it was null, so the form opened empty.
        $links = [['type' => 'link-item', 'fields' => ['label' => 'Docs', 'url' => 'https://example.test']]];
        $model = $this->store('demo', ['links' => $links, 'nested' => ['deep' => ['x' => 1]]]);

        $this->assertSame($links, $model->{'settings->links'});
        $this->assertSame('Docs', $model->getAttribute('settings->links->0->fields->label'));
        $this->assertSame(1, $model->{'settings->nested->deep->x'});
        $this->assertNull($model->{'settings->missing'});
        $this->assertSame('demo', $model->slug);

        // Writing through an arrow key (as Nova does on save) still works and reads back.
        $model->setAttribute('settings->links', null);
        $model->setAttribute('settings->links->0->type', 'link-item');
        $model->setAttribute('settings->links->0->fields->label', 'New');
        $model->save();

        $this->assertSame([['type' => 'link-item', 'fields' => ['label' => 'New']]], $model->fresh()->{'settings->links'});
    }

    #[Test]
    public function the_default_is_used_for_missing_and_null_values(): void
    {
        // #19: a key saved empty from Nova is stored as null.
        $this->store('app', ['some_value' => null, 'zero' => 0, 'off' => false]);

        $this->assertSame(5000, settings('app', 'some_value', 5000));
        $this->assertSame(5000, settings('app', 'not_there', 5000));
        $this->assertSame(5000, settings('nothing', 'some_value', 5000));
        $this->assertSame(['x'], settings('app', 'not_there', ['x']));
        $this->assertSame('lazy', settings('app', 'not_there', fn () => 'lazy'));
        $this->assertSame(0, settings('app', 'zero', 5000));
        $this->assertFalse(settings('app', 'off', true));
    }

    #[Test]
    public function it_reads_the_settings_of_another_env(): void
    {
        $this->store('app', ['mode' => 'live'], 'production');
        $this->store('app', ['mode' => 'test']);

        $this->assertSame('test', settings('app', 'mode'));
        $this->assertSame('live', settings('app', 'mode', env: 'production'));
    }

    #[Test]
    public function saving_or_deleting_settings_refreshes_what_settings_returns(): void
    {
        // #18: the cache and the in-process config copy are both cleared.
        $model = $this->store('app', ['name' => 'Old']);
        $this->assertSame('Old', settings('app', 'name'));

        $model->update(['settings' => ['name' => 'New']]);
        $this->assertSame('New', settings('app', 'name'));

        $model->delete();
        $this->assertNull(settings('app', 'name'));
    }

    #[Test]
    public function it_reads_from_the_cache_without_querying_again(): void
    {
        $this->store('app', ['name' => 'Cached']);
        settings('app', 'name');
        config(['nova-settings.storage' => []]);

        DB::enableQueryLog();
        $this->assertSame('Cached', settings('app', 'name'));
        $this->assertSame([], DB::getQueryLog());
    }

    #[Test]
    public function changes_are_logged_with_activitylog(): void
    {
        $model = $this->store('app', ['name' => 'Old']);
        $model->update(['settings' => ['name' => 'New']]);

        $this->assertSame(2, DB::table('activity_log')->where('subject_type', Settings::class)->count());
    }

    private function store(string $slug, array $settings, string $env = 'testing'): Settings
    {
        return Settings::create([
            'slug' => $slug,
            'env' => $env,
            'type' => General::class,
            'settings' => $settings,
        ]);
    }
}
