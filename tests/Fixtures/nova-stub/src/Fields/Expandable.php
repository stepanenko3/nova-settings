<?php

namespace Laravel\Nova\Fields;

trait Expandable
{
    public $alwaysShow = false;

    public function alwaysShow(): static
    {
        $this->alwaysShow = true;

        return $this;
    }

    public function shouldBeExpanded(): bool
    {
        return $this->alwaysShow;
    }
}
