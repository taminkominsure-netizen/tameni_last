<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkDeleteClientsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only super admins and admins can bulk delete
        return auth()->check() && auth()->user()->hasRole(['super_admin', 'admin']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'clients_ids' => [
                'required',
                'array',
                'min:1',
                'max:50', // Prevent accidentally deleting too many at once
            ],
            'clients_ids.*' => [
                'required',
                'integer',
                'exists:clients,id',
            ],
            'type' => [
                'nullable',
                'in:5000,delete',
            ],
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'clients_ids.required' => 'يجب تحديد العملاء للحذف',
            'clients_ids.array' => 'صيغة البيانات غير صحيحة',
            'clients_ids.min' => 'يجب تحديد عميل واحد على الأقل',
            'clients_ids.max' => 'لا يمكن حذف أكثر من 50 عميل في المرة الواحدة',
            'clients_ids.*.exists' => 'أحد العملاء المحددين غير موجود',
            'type.in' => 'نوع العملية غير صحيح',
        ];
    }
}
