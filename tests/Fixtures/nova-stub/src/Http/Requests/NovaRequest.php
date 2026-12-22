<?php

namespace Laravel\Nova\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Test-only stand-in for Laravel Nova's NovaRequest.
 */
class NovaRequest extends FormRequest
{
    public function isCreateOrAttachRequest(): bool
    {
        return false;
    }

    public function isUpdateOrUpdateAttachedRequest(): bool
    {
        return false;
    }
}
