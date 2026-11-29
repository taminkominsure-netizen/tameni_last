<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepFourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required',
            'total_price' => 'required|numeric',
            'national_number' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'الاسم مطلوب',
            'national_number' => 'الرقم القومى مطلوب',
            'total_price.required' => 'هذا الحقل مطلوب',
            'total_price.numeric' => 'هذا الحقل يجب ان يكون رقم',
        ];
    }
}
