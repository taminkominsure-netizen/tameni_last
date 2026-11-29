<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'national_number' => 'required|numeric|digits:10',
            'phone' => 'nullable|numeric|digits:10',
            'serial_number' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'national_number.required' => 'الرقم الوطني مطلوب',
            'national_number.numeric' => 'الرقم الوطني يجب أن يحتوي على أرقام فقط',
            'national_number.digits' => 'الرقم الوطني يجب أن يكون 10 أرقام',
            'phone.numeric' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط',
            'phone.digits' => 'رقم الهاتف يجب أن يكون 10 أرقام',
        ];
    }
}
