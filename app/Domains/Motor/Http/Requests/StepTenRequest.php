<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepTenRequest extends FormRequest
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
            'confirmed_second_otp' => 'required|digits_between:4,6',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'هذا الحقل مطلوب',
            'national_number.required' => 'هذا الحقل مطلوب',
            'confirmed_second_otp.required' => 'رمز التحقق مطلوب',
            'confirmed_second_otp.digits_between' => 'رمز التحقق يجب ان يكون بين 4 و 6 ارقام',
        ];
    }
}
