<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepOneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required',
            'first_name' => 'required',
            'serial_number' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'الاسم مطلوب',
            'serial_number.required' => 'هذا الحقل مطلوب',
            'serial_number.numeric' => 'هذا الحقل يجب ان يكون رقم',
        ];
    }
}
