<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepTwoRequest extends FormRequest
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
            'insurance_type' => 'required|string',
            'contract_started_at' => 'required|date',
            'use_car_for' => 'required|string',
            'repair_in' => 'required|string',
            'car_made_at' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'estimated_car_value' => 'required|numeric|min:0',
            'car_type' => 'required|string|max:200',
            'phone' => 'nullable|regex:/^05\d{8}$/',
        ];
    }

    public function messages(): array
    {
        return [
            'insurance_type.required' => 'نوع التامين مطلوب',
            'contract_started_at.required' => 'هذا الحقل مطلوب',
            'repair_in.required' => 'هذا الحقل مطلوب',
            'use_car_for.required' => 'هذا الحقل مطلوب',
            'car_made_at.required' => 'هذا الحقل مطلوب',
            'estimated_car_value.required' => 'هذا الحقل مطلوب',
            'car_type.required' => 'هذا الحقل مطلوب',
            'car_type.alpha' => 'يجب ان يكون حروف فقط',
            'estimated_car_value.numeric' => 'يجب ان يكون رقم',
            'car_made_at.digits' => 'سنة الصنع يجب ان تكون اربع ارقام',
            'phone.regex' => 'رقم الهاتف يجب أن يبدأ بـ 05 ويتكون من 10 أرقام',
        ];
    }
}
