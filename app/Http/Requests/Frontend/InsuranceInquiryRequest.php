<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\KsaNationalIdRule;
use App\Rules\VinNumberRule;
use App\Rules\CustomsCardRule;
use App\Rules\SaudiMobileRule;
use App\Rules\CaptchaRule;

/**
 * طلب استعلام تأمين المركبات
 * 
 * يتحقق من صحة جميع بيانات النموذج قبل إرسالها
 * استخدام validated() لاسترجاع البيانات المُتحقق منها
 * 
 * @property string|null $identity_number
 * @property string|null $seller_identity_number
 * @property string|null $serial_number
 * @property string|null $customs_card
 * @property string|null $phone
 * @property string|null $form_type
 * @property string|null $vehicle_registration
 * @property string|null $captcha_verification
 * @property bool|null $agreement
 * 
 * @method bool filled(string $key)
 * @method void merge(array $input)
 * @method bool has(string $key)
 */
class InsuranceInquiryRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مخولاً لإجراء هذا الطلب
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * قواعد التحقق للطلب
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // ============ الغرض من التأمين ============
            'form_type' => [
                'required',
                Rule::in(['new', 'transfer']),
            ],

            // ============ نوع تسجيل المركبة ============
            'vehicle_registration' => [
                'required',
                Rule::in(['serial', 'customs']),
            ],

            // ============ رقم الهوية/الإقامة (المشتري) ============
            'identity_number' => [
                'required',
                'string',
                'size:10',
                new KsaNationalIdRule(),
            ],

            // ============ رقم هوية/إقامة البائع (عند نقل الملكية فقط) ============
            'seller_identity_number' => [
                'required_if:form_type,transfer',
                'nullable',
                'string',
                'size:10',
                new KsaNationalIdRule(),
            ],

            // ============ الرقم التسلسلي (VIN) - مطلوب مع الاستمارة ============
            'serial_number' => [
                'required_if:vehicle_registration,serial',
                'prohibited_if:vehicle_registration,customs',
                'string',
                'min:6',
                'max:10',
                'regex:/^[0-9]{6,10}$/',
            ],

            // ============ رقم الهيكل VIN - مطلوب مع رقم الهيكل ============
            'customs_card' => [
                'required_if:vehicle_registration,customs',
                'prohibited_if:vehicle_registration,serial',
                'string',
                'size:17',
                'regex:/^[A-HJ-NPR-Z0-9]{17}$/i',
                new CustomsCardRule(),
            ],

            // ============ رقم الجوال (اختياري) ============
            'phone' => [
                'nullable',
                'string',
                'size:9',
                new SaudiMobileRule(),
            ],

            // ============ رمز التحقق (Captcha) ============
            'captcha_verification' => [
                'required',
                'string',
                new CaptchaRule(),
            ],

            // ============ الموافقة على الشروط ============
            'agreement' => [
                'required',
                'accepted',
            ],
        ];
    }

    /**
     * رسائل الخطأ المخصصة
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // form_type
            'form_type.required' => 'الرجاء اختيار الغرض من التأمين (تأمين جديد أو نقل ملكية).',
            'form_type.in' => 'قيمة الغرض غير صحيحة. الرجاء الاختيار بين (تأمين جديد / نقل ملكية).',

            // vehicle_registration
            'vehicle_registration.required' => 'الرجاء اختيار نوع تسجيل المركبة.',
            'vehicle_registration.in' => 'قيمة نوع التسجيل غير صحيحة. الرجاء الاختيار بين (استمارة / بطاقة جمركية).',

            // identity_number
            'identity_number.required' => 'رقم الهوية/الإقامة مطلوب.',
            'identity_number.size' => 'رقم الهوية/الإقامة يجب أن يكون 10 أرقام.',

            // seller_identity_number
            'seller_identity_number.required_if' => 'رقم هوية/إقامة البائع مطلوب عند اختيار نقل ملكية.',
            'seller_identity_number.size' => 'رقم هوية/إقامة البائع يجب أن يكون 10 أرقام.',

            // serial_number
            'serial_number.required_if' => 'الرقم التسلسلي مطلوب عند اختيار الاستمارة.',
            'serial_number.prohibited_if' => 'لا يمكن إدخال الرقم التسلسلي عند اختيار رقم الهيكل (VIN).',
            'serial_number.min' => 'الرقم التسلسلي يجب أن يكون على الأقل 6 أرقام.',
            'serial_number.max' => 'الرقم التسلسلي يجب ألا يتجاوز 10 أرقام.',
            'serial_number.regex' => 'الرقم التسلسلي يجب أن يحتوي على أرقام فقط (6-10 أرقام).',

            // customs_card
            'customs_card.required_if' => 'رقم الهيكل (VIN) مطلوب عند اختيار رقم الهيكل.',
            'customs_card.prohibited_if' => 'لا يمكن إدخال رقم الهيكل (VIN) عند اختيار الاستمارة.',
            'customs_card.size' => 'رقم الهيكل (VIN) يجب أن يكون 17 خانة بالضبط.',
            'customs_card.regex' => 'رقم الهيكل (VIN) يحتوي على أحرف أو أرقام غير صحيحة.',

            // phone
            'phone.size' => 'رقم الجوال يجب أن يكون 9 أرقام (5 ثم 8 أرقام).',

            // captcha_verification
            'captcha_verification.required' => 'رمز التحقق مطلوب.',

            // agreement
            'agreement.required' => 'يجب الموافقة على منح الحق بالاستعلام.',
            'agreement.accepted' => 'يجب قبول الشروط قبل المتابعة.',
        ];
    }

    /**
     * تحضير البيانات قبل التحقق
     * 
     * تنظيف وتنسيق البيانات المدخلة
     */
    protected function prepareForValidation(): void
    {
        $cleanData = [];

        // تنظيف رقم الهوية من المسافات والرموز (أرقام فقط)
        if ($this->filled('identity_number')) {
            $cleanData['identity_number'] = preg_replace('/\D/', '', $this->identity_number);
        }

        // تنظيف رقم هوية البائع (أرقام فقط)
        if ($this->filled('seller_identity_number')) {
            $cleanData['seller_identity_number'] = preg_replace('/\D/', '', $this->seller_identity_number);
        }

        // تنظيف الرقم التسلسلي (أرقام فقط، 6-10 أرقام)
        if ($this->filled('serial_number')) {
            $cleanData['serial_number'] = preg_replace('/\D/', '', $this->serial_number);
        }

        // تنظيف رقم الهيكل VIN (حروف وأرقام، uppercase، بدون مسافات/رموز)
        if ($this->filled('customs_card')) {
            $cleanData['customs_card'] = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $this->customs_card));
        }

        // تنظيف رقم الجوال (أرقام فقط)
        if ($this->filled('phone')) {
            $cleanData['phone'] = preg_replace('/\D/', '', $this->phone);
        }

        // دمج البيانات المنظفة دفعة واحدة
        if (!empty($cleanData)) {
            $this->merge($cleanData);
        }
    }
}
