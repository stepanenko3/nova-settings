<?php

namespace Laravel\Nova;

use Illuminate\Database\Eloquent\Model;

/** Test-only stand-in for Laravel\Nova\Resource: wraps a model and proxies its attributes. */
abstract class Resource
{
    public static $model;

    public static $title = 'id';

    public static $search = ['id'];

    public function __construct(public $resource = null)
    {
        $this->resource ??= static::newModel();
    }

    public static function newModel()
    {
        return new static::$model();
    }

    public static function label()
    {
        return class_basename(static::class);
    }

    public function __get($key)
    {
        return $this->resource->{$key};
    }

    public function __isset($key)
    {
        return isset($this->resource->{$key});
    }
}
