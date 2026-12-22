<?php

namespace Laravel\Nova;

/** Test-only stand-in for Laravel\Nova\Panel: new Panel($name, $fields); the fields are in $data, as in Nova. */
class Panel
{
    public $data;

    public function __construct(public $name, $fields = [])
    {
        $this->data = is_callable($fields) ? $fields() : $fields;
    }
}
