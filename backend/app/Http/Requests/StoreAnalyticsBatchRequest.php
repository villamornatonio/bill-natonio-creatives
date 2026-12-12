<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnalyticsBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visitor_id' => ['required', 'uuid'],
            'events' => ['required', 'array', 'min:1', 'max:20'],
            'events.*.path' => ['required', 'string', 'starts_with:/', 'max:255'],
            'events.*.referrer' => ['nullable', 'url', 'max:500'],
            'events.*.occurred_at' => ['required', 'date'],
        ];
    }
}
