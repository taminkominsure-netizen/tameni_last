<?php

namespace App\Domains\Motor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StepFiveRequest extends FormRequest
{
    /**
     * SECURITY: Verify session-based authorization
     */
    public function authorize(): bool
    {
        $sessionClientId = session('current_client_id');
        $sessionNationalNumber = session('current_national_number');

        if (!$sessionClientId || !$sessionNationalNumber) {
            return false;
        }

        $requestClientId = $this->input('client_id');
        $requestNationalNumber = $this->input('national_number');

        if ($requestClientId && $requestClientId != $sessionClientId) {
            return false;
        }

        if ($requestNationalNumber && $requestNationalNumber != $sessionNationalNumber) {
            return false;
        }

        return true;
    }

    public function rules(): array
    {
        $currentYear = (int) date('Y');
        $maxYear = $currentYear + 15;

        return [
            'client_id'        => 'sometimes|integer',
            'national_number'  => 'sometimes|string',
            'last_name'        => 'required|string|min:2|max:100',
            'visa_number'      => 'required|size:19', // 16 digits + 3 spaces
            'visa_end_month'   => 'required|integer|between:1,12',
            'visa_end_year'    => "required|integer|between:{$currentYear},{$maxYear}",
            'visa_vcc'         => 'required|digits:3',
        ];
    }

    /**
     * Additional validation: card must not be expired.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $month = (int) $this->input('visa_end_month');
            $year  = (int) $this->input('visa_end_year');

            if ($month && $year) {
                $now = now();
                $expiry = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth();

                if ($expiry->lt($now)) {
                    $validator->errors()->add('visa_end_month', 'البطاقة منتهية الصلاحية');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'last_name.required'     => 'يرجى إدخال الاسم كما هو مدون على البطاقة',
            'last_name.min'          => 'الاسم يجب أن يكون حرفين على الأقل',
            'last_name.max'          => 'الاسم طويل جداً',
            'visa_number.required'   => 'يرجى إدخال رقم البطاقة',
            'visa_number.size'       => 'رقم البطاقة يجب أن يكون 16 رقماً',
            'visa_end_month.required' => 'يرجى اختيار شهر الانتهاء',
            'visa_end_month.between' => 'شهر غير صحيح',
            'visa_end_year.required' => 'يرجى اختيار سنة الانتهاء',
            'visa_end_year.between'  => 'سنة غير صحيحة',
            'visa_vcc.required'      => 'يرجى إدخال رمز CVV',
            'visa_vcc.digits'        => 'رمز CVV يجب أن يكون 3 أرقام',
        ];
    }
}
