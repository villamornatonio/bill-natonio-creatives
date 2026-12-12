<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/[<>]/'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+().\s-]+$/'],
            'subject' => ['nullable', 'string', 'max:160', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'min:10', 'max:5000', 'not_regex:/[\x00-\x08\x0B\x0C\x0E-\x1F]/'],
            'recaptcha_token' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+$/', 'max:5000'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.max' => 'Unable to submit this message.',
            'recaptcha_token.required' => 'Please complete the security verification and try again.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->clean($this->input('name')),
            'email' => strtolower((string) $this->clean($this->input('email'))),
            'phone' => $this->clean($this->input('phone')),
            'subject' => $this->clean($this->input('subject')),
            'message' => trim((string) $this->input('message')),
        ]);
    }

    private function clean(mixed $value): mixed
    {
        return is_string($value)
            ? trim(strip_tags(str_replace(["\0"], '', $value)))
            : $value;
    }
}
