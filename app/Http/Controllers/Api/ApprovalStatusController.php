<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsuranceRequest;
use Illuminate\Http\Request;

class ApprovalStatusController extends Controller
{
    /**
     * Check the approval status of an insurance request
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function check($id)
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);

            if (!$insuranceRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'الطلب غير موجود'
                ], 404);
            }

            // Check the new request_status field
            if ($insuranceRequest->request_status === 'approved') {
                return response()->json([
                    'status' => 'approved',
                    'next_page' => $insuranceRequest->next_page ?? '/beforeCallProcess',
                    'message' => 'تمت الموافقة على طلبك',
                    'approved_at' => $insuranceRequest->approved_at
                ]);
            }

            if ($insuranceRequest->request_status === 'rejected') {
                return response()->json([
                    'status' => 'rejected',
                    'next_page' => $insuranceRequest->next_page ?? '/payment-failed',
                    'rejection_reason' => $insuranceRequest->rejection_reason ?? 'تم رفض الطلب',
                    'message' => 'تم رفض الطلب',
                    'rejected_at' => $insuranceRequest->rejected_at
                ]);
            }

            // Still pending
            return response()->json([
                'status' => 'pending',
                'message' => 'الطلب قيد المراجعة'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
