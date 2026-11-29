<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * عرض جميع المدفوعات
     */
    public function index()
    {
        $payments = Payment::with(['user', 'insurance'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.payments.index', compact('payments'));
    }
    
    /**
     * عرض تفاصيل دفعة معينة
     */
    public function show($id)
    {
        $payment = Payment::with(['user', 'insurance'])->findOrFail($id);
        
        return view('admin.payments.show', compact('payment'));
    }
    
    /**
     * تحديث حالة الدفع
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,failed,refunded',
            'notes' => 'nullable|string',
        ]);
        
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $payment->notes,
        ]);
        
        return redirect()->back()->with('success', 'تم تحديث حالة الدفع بنجاح');
    }
}
