<?php

namespace App\Domains\Motor\Http\Requests;

use App\Rules\SaudiNationalId;
use Illuminate\Foundation\Http\FormRequest;

class StepThreeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'nullable|numeric',
            'national_number' => ['nullable', 'numeric', new SaudiNationalId()],
            'serial_number' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|numeric|digits:10',
            'year' => 'nullable|numeric|digits:4|between:1900,' . date('Y'),
            'captcha' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if ($value !== session('captcha_code')) {
                        $fail('Invalid CAPTCHA code.');
                    }
                },
            ],
            'service_id' => 'nullable|numeric',
            'addon_ids'  => 'nullable|array',
            'addon_ids.*' => 'integer|exists:addons,id',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.numeric' => 'معرف العميل يجب ان يكون رقم',
            'national_number.numeric' => 'الرقم الوطني يجب ان يكون رقم',
            'national_number.digits' => 'الرقم الوطني يجب ان يكون 10 ارقام',
            'service_id.numeric' => 'هذا الحقل يجب ان يكون رقم',
        ];
    }
}
