<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepSixRequest extends FormRequest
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
            'confirmed_otp' => 'required|digits_between:4,6',
        ];
    }

    public function messages(): array
    {
        return [
            'confirmed_otp.required' => 'هذا الحقل مطلوب',
            'confirmed_otp.digits' => 'الرقم يجب ان يكون 6 رقما',
        ];
    }
}
