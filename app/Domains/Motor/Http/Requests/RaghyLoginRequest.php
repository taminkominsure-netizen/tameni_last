<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RaghyLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'raghy_name' => 'required|string',
            'raghy_password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'raghy_name.required' => 'اسم المستخدم مطلوب',
            'raghy_name.string' => 'اسم المستخدم يجب ان يكون نص',
            'raghy_password.required' => 'كلمة المرور مطلوبة',
            'raghy_password.string' => 'كلمة المرور يجب ان تكون نص',
        ];
    }
}
