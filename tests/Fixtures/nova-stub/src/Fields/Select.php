<?php

namespace Laravel\Nova\Fields;

class Select extends Field
{
    public $component = 'select-field';

    public function options($options): static
    {
        return $this->withMeta(['options' => is_callable($options) ? $options() : $options]);
    }
}
