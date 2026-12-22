# Release Notes

## 2.0.1

- Fixed (#13): a `Repeater` in a settings type opened empty on the edit form (the rows were stored), and saving
  the form again erased them. Nova's Repeater reads `$model->{'settings->links'}`, which Eloquent answered with
  null; the `Settings` model now reads `column->path` keys from the JSON column. `MultiSelect` already worked.

## 2.0.0 (unreleased)

- Requires PHP 8.2+, Laravel 12 or 13, Nova 5 and spatie/laravel-activitylog 4.12+ or 5.
- Fixed (#19): `settings()` returns the default when the stored value is null (a field left empty);
  the default can be any type (it was cast to a string) or a Closure.
- Fixed (#18): saving or deleting settings also clears the copy `settings()` keeps in the config
  of the running process (long-running workers, the same request), not only the cache.
- The resource uses `config('nova-settings.model')` everywhere (also `Resource::$model`, the unique rule's
  table) and the menu links to `config('nova-settings.resource')`.
- Only classes extending `AbstractType` are instantiated from the `type` column.
- Removed the `fields` attribute (there is no such column).
- Tests (PHPUnit on a Nova stub, SQLite) and CI.
- The Nova Composer repository is now `https://nova.laravel.com`.
