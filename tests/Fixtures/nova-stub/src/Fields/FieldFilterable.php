<?php

namespace Laravel\Nova\Fields;

use Laravel\Nova\Http\Requests\NovaRequest;

trait FieldFilterable
{
    public function resolveFilter(NovaRequest $request)
    {
        return $this->makeFilter($request);
    }

    abstract protected function makeFilter(NovaRequest $request);
}
