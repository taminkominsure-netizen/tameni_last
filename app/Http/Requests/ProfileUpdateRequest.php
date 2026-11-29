<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     * Sanitize inputs to prevent XSS attacks
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitizeInput($this->input('name')),
            'email' => $this->sanitizeInput($this->input('email')),
        ]);
    }

    /**
     * Sanitize input to prevent XSS attacks
     *
     * @param string|null $value
     * @return string|null
     */
    protected function sanitizeInput(?string $value): ?string
    {
        if (is_null($value)) {
            return null;
        }

        // Strip HTML and PHP tags
        $value = strip_tags($value);

        // Remove any potential script tags that might have been encoded
        $value = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $value);

        // Trim whitespace
        return trim($value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
        ];
    }
}
