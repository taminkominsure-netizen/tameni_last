<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepNineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|numeric',
            'national_number' => 'required|numeric',
            'phone' => 'required|numeric|digits:10',
            'network_id' => 'required|numeric|exists:mobile_companies,id',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'هذا الحقل مطلوب',
            'national_number.required' => 'هذا الحقل مطلوب',
            'phone.required' => 'رقم الجوال مطلوب',
            'phone.numeric' => 'رقم الجوال يجب ان يكون رقم',
            'phone.digits' => 'يجب ان يكون 10 ارقام',
            'network_id.required' => 'يرجى اختيار الشبكة',
            'network_id.numeric' => 'يرجى اختيار الشبكة',
            'network_id.exists' => 'يرجى اختيار شبكة صحيحة',
        ];
    }
}
