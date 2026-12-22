<?php

namespace Laravel\Nova\Fields;

use JsonSerializable;

/** Test-only stand-in: the constructor, meta and serialization of Nova's Field. */
abstract class Field implements JsonSerializable
{
    public $component;

    public $name;

    public $attribute;

    public $resolveCallback;

    public $showOnIndex = true;

    public $meta = [];

    public function __construct($name, $attribute = null, ?callable $resolveCallback = null)
    {
        $this->name = $name;
        $this->attribute = $attribute ?? str_replace(' ', '_', strtolower($name));
        $this->resolveCallback = $resolveCallback;
    }

    public static function make(...$arguments): static
    {
        return new static(...$arguments);
    }

    public $showOnCreation = true;

    public $readonlyCallback;

    public $rules = [];

    public $creationRules = [];

    public $updateRules = [];

    public $sortable = false;

    public function hideFromIndex(): static
    {
        $this->showOnIndex = false;

        return $this;
    }

    public function hideWhenCreating(): static
    {
        $this->showOnCreation = false;

        return $this;
    }

    public function exceptOnForms(): static
    {
        return $this;
    }

    public function onlyOnDetail(): static
    {
        $this->showOnIndex = false;

        return $this;
    }

    public function sortable(): static
    {
        $this->sortable = true;

        return $this;
    }

    public function readonly($callback = true): static
    {
        $this->readonlyCallback = $callback;

        return $this;
    }

    public function rules($rules): static
    {
        $this->rules = is_array($rules) ? $rules : func_get_args();

        return $this;
    }

    public function creationRules($rules): static
    {
        $this->creationRules = is_array($rules) ? $rules : func_get_args();

        return $this;
    }

    public function updateRules($rules): static
    {
        $this->updateRules = is_array($rules) ? $rules : func_get_args();

        return $this;
    }

    public function withMeta(array $meta): static
    {
        $this->meta = array_merge($this->meta, $meta);

        return $this;
    }

    public function fill(\Laravel\Nova\Http\Requests\NovaRequest $request, object $model): void
    {
        $this->fillAttributeFromRequest($request, $this->attribute, $model, $this->attribute);
    }

    protected function fillAttributeFromRequest(\Laravel\Nova\Http\Requests\NovaRequest $request, $requestAttribute, $model, $attribute)
    {
        if ($request->exists($requestAttribute)) {
            $model->{$attribute} = $request[$requestAttribute];
        }
    }

    public function jsonSerialize(): array
    {
        return array_merge([
            'component' => $this->component,
            'name' => $this->name,
            'attribute' => $this->attribute,
            'uniqueKey' => $this->attribute . '-default-' . $this->component,
        ], $this->meta);
    }
}
