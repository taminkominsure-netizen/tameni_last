<?php

namespace App\Domains\Payment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Payment\Services\PaymentFlowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Payment Flow Controller — Handles the multi-step insurance payment journey.
 *
 * Thin controller: delegates all business logic to PaymentFlowService.
 * Extracted from NewProcessController as part of Phase 4 DDD refactoring.
 */
class PaymentFlowController extends Controller
{
    /**
     * Initiate payment — store amount/client in session, show payment form.
     */
    public function initiate(Request $request, PaymentFlowService $paymentFlow): View
    {
        $data = $paymentFlow->initiatePayment($request);

        return view('frontend.newPayment', $data);
    }

    /**
     * Display payment step 2 — order summary before card entry.
     */
    public function payStep2(Request $request, PaymentFlowService $paymentFlow): View
    {
        $data = $paymentFlow->preparePaymentStep2Data();

        return view('frontend.newGoToPayStep2', $data);
    }

    /**
     * Store contact/billing data and redirect to payment step 2.
     */
    public function submitContactData(Request $request, PaymentFlowService $paymentFlow): RedirectResponse
    {
        $paymentFlow->handleContactDataSubmission($request);

        return redirect()->route('frontend.newGoToPayStep2');
    }

    /**
     * Submit payment with card details.
     */
    public function submitPayment(Request $request, PaymentFlowService $paymentFlow): RedirectResponse
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:255',
            'last_name'      => 'required|string|max:255',
            'visa_number'    => ['required', 'regex:/^\d{16}$/'],
            'visa_end_month' => 'required|integer|between:1,12',
            'visa_end_year'  => 'required|integer|min:' . now()->year,
            'visa_vcc'       => 'required|digits:3',
        ]);

        $client = $paymentFlow->processPaymentClient(
            $request->input('identity_number'),
            $validated,
            session()->all(),
        );

        session()->put('payment.client_id', $client->id);

        return redirect()->route('frontend.newGoToPayStep2');
    }
}
