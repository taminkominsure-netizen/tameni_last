<?php

namespace App\Http\Controllers\Api;

use App\Events\DashboardUpdated;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TestWebSocketController extends Controller
{
    public function testDashboard()
    {
        try {
            $data = [
                'totalRequests' => rand(10, 100),
                'totalPayments' => rand(5, 50),
                'activeVisitors' => rand(1, 20),
            ];

            broadcast(new DashboardUpdated(
                'statistics_update',
                $data,
                'تحديث إحصائيات Dashboard - حدث اختباري'
            ));

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال حدث Dashboard بنجاح',
                'eventType' => 'statistics_update',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testPayment()
    {
        try {
            $data = [
                'id' => rand(1000, 9999),
                'amount' => rand(100, 1000),
                'insurance_type' => 'تأمين شامل',
                'status' => 'paid',
                'customer_name' => 'عميل تجريبي'
            ];

            broadcast(new DashboardUpdated(
                'new_insurance_request',
                $data,
                'طلب تأمين جديد - اختبار'
            ));

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال حدث دفعة بنجاح',
                'eventType' => 'new_insurance_request',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function testVisitor()
    {
        try {
            $data = [
                'ip' => request()->ip(),
                'route' => '/test',
                'userAgent' => request()->userAgent(),
                'sessionId' => session()->getId(),
            ];

            broadcast(new DashboardUpdated(
                'visitor_online',
                $data,
                'زائر جديد دخل الموقع - اختبار'
            ));

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال حدث زائر بنجاح',
                'eventType' => 'visitor_online',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}
