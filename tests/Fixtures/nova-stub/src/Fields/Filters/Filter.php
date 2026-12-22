<?php

namespace Laravel\Nova\Fields\Filters;

abstract class Filter
{
    public function __construct(public $field) {}
}
