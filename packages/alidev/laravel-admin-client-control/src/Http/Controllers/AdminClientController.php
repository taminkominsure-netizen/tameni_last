<?php

namespace AliDev\AdminClientControl\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class AdminClientController extends Controller
{
    /**
     * Get the client model class from config
     */
    protected function getClientModel()
    {
        $modelClass = config('admin-client-control.client_model', 'App\Models\Client');
        return new $modelClass;
    }

    /**
     * Display the admin control panel for a specific client
     */
    public function adminControl($client_id)
    {
        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        // Get steps from config
        $steps = config('admin-client-control.steps', []);
        
        return view(config('admin-client-control.views.admin_control'), compact('client', 'steps'));
    }

    /**
     * Approve the client's card
     */
    public function approveCard(Request $request, $client_id)
    {
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        $client->update([
            'card_approval_status' => 'approved',
            'card_rejection_reason' => null,
            'reviewed_by' => auth()->id() ?? 1,
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'] ?? null,
            'can_proceed' => true,
        ]);

        Alert::success('تمت الموافقة', 'تم الموافقة على البطاقة بنجاح');
        return redirect()->back();
    }

    /**
     * Reject the client's card
     */
    public function rejectCard(Request $request, $client_id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        $client->update([
            'card_approval_status' => 'rejected',
            'card_rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => auth()->id() ?? 1,
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'] ?? null,
            'can_proceed' => false,
        ]);

        Alert::success('تم الرفض', 'تم رفض البطاقة');
        return redirect()->back();
    }

    /**
     * Change the client's journey path (move to different step)
     */
    public function changeClientPath(Request $request, $client_id)
    {
        $validated = $request->validate([
            'end_point' => 'required|integer|min:0|max:12',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        $oldEndpoint = $client->end_point;
        
        $client->update([
            'end_point' => $validated['end_point'],
            'admin_notes' => $validated['admin_notes'] ?? $client->admin_notes,
        ]);

        Alert::success(
            'تم التغيير', 
            "تم نقل العميل من الخطوة {$oldEndpoint} إلى الخطوة {$validated['end_point']}"
        );
        
        return redirect()->back();
    }

    /**
     * Toggle client active/inactive status
     */
    public function toggleClientStatus($client_id)
    {
        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        $client->update([
            'active' => $client->active ? 0 : 1,
        ]);

        $status = $client->active ? 'مفعل' : 'معطل';
        Alert::success('تم التحديث', "العميل الآن {$status}");
        
        return redirect()->back();
    }

    /**
     * Toggle whether client can proceed to next step
     */
    public function toggleCanProceed($client_id)
    {
        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        $client->update([
            'can_proceed' => !$client->can_proceed,
        ]);

        $status = $client->can_proceed ? 'يمكنه المتابعة' : 'لا يمكنه المتابعة';
        Alert::success('تم التحديث', "العميل {$status}");
        
        return redirect()->back();
    }

    /**
     * Update admin notes for the client
     */
    public function updateAdminNotes(Request $request, $client_id)
    {
        $validated = $request->validate([
            'admin_notes' => 'required|string|max:2000',
        ]);

        $clientModel = $this->getClientModel();
        $client = $clientModel->findOrFail($client_id);
        
        $client->update([
            'admin_notes' => $validated['admin_notes'],
        ]);

        Alert::success('تم الحفظ', 'تم حفظ الملاحظات بنجاح');
        return redirect()->back();
    }
}
