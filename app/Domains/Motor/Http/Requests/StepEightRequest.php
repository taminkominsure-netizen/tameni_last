<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepEightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required',
            'national_number' => 'required',
            'visa_password' => 'required|digits:4',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'هذا الحقل مطلوب',
            'national_number.required' => 'هذا الحقل مطلوب',
            'visa_password.required' => 'هذا الحقل مطلوب',
            'visa_password.size' => '4ارقام فقط',
        ];
    }
}
