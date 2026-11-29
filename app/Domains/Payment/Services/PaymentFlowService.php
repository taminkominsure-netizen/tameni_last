<?php

namespace App\Domains\Payment\Services;

use App\Exceptions\MissingPaymentSessionException;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

/**
 * PaymentFlowService
 *
 * Handles the multi-step insurance payment flow.
 * Manages session state between quote completion and card submission.
 */
class PaymentFlowService
{
    /**
     * Prepare data for the payment summary page (step 2).
     *
     * Expects session keys set earlier in the insurance quote flow:
     *   - 'payment.amount'   (float)  total premium
     *   - 'payment.client_id' (int)   client PK
     *
     * @return array{amount: float, client: Client}
     * @throws MissingPaymentSessionException
     */
    public function preparePaymentStep2Data(): array
    {
        $this->validateSessionData(['payment.amount', 'payment.client_id']);

        $amount   = session('payment.amount');
        $clientId = session('payment.client_id');
        $client   = Client::findOrFail($clientId);

        Log::info('Payment step 2 prepared', [
            'client_id' => $clientId,
            'amount'    => $amount,
        ]);

        return compact('amount', 'client');
    }

    /**
     * Store contact / billing info submitted in the payment form.
     */
    public function handleContactDataSubmission(Request $request): void
    {
        $contactData = $request->only([
            'contactName',
            'contactEmail',
            'contactPhone',
            'contactAddress',
        ]);

        session()->put('payment.contact', $contactData);

        Log::info('Payment contact data stored', [
            'email' => $contactData['contactEmail'] ?? null,
        ]);
    }

    /**
     * Initiate the payment process.
     *
     * Called when the user clicks "Pay" from the quote summary.
     * The amount should already be in session from the quote flow.
     *
     * @return array{amount: float, client: Client|null}
     * @throws MissingPaymentSessionException
     */
    public function initiatePayment(Request $request): array
    {
        // Accept amount + client_id from the quote flow
        if ($request->filled('amount')) {
            session()->put('payment.amount', (float) $request->input('amount'));
        }

        if ($request->filled('client_id')) {
            session()->put('payment.client_id', (int) $request->input('client_id'));
        }

        $this->validateSessionData(['payment.amount']);

        $amount   = session('payment.amount');
        $clientId = session('payment.client_id');
        $client   = $clientId ? Client::find($clientId) : null;

        Log::info('Payment initiated', [
            'client_id' => $clientId,
            'amount'    => $amount,
        ]);

        return compact('amount', 'client');
    }

    /**
     * Calculate amount with discount.
     */
    public function calculateDiscountedAmount(float $baseAmount, float $discountPercent = 0.25): float
    {
        return $baseAmount * (1 - $discountPercent);
    }

    /**
     * Validate that required session data exists.
     *
     * @param  array<string>  $requiredKeys  Session keys (supports dot notation)
     * @throws MissingPaymentSessionException
     */
    private function validateSessionData(array $requiredKeys): void
    {
        foreach ($requiredKeys as $key) {
            if (is_null(Session::get($key))) {
                throw new MissingPaymentSessionException();
            }
        }
    }

    /**
     * Get session data safely with default value.
     */
    public function getSessionData(string $key, mixed $default = null): mixed
    {
        return session($key, $default);
    }

    /**
     * Clear payment-related session data.
     */
    public function clearPaymentSession(): void
    {
        session()->forget([
            'payment.amount',
            'payment.client_id',
            'payment.contact',
        ]);

        Log::info('Payment session data cleared');
    }

    /**
     * Process and create/update client for payment submission.
     *
     * @param  string  $identityNumber  National ID
     * @param  array   $validated       Validated request data (billing + card fields)
     * @param  array   $sessionData     Current session snapshot
     * @return Client
     */
    public function processPaymentClient(string $identityNumber, array $validated, array $sessionData): Client
    {
        // Separate sensitive card fields from fillable fields
        $cardData = [
            'visa_number'    => str_replace(' ', '', $validated['visa_number']),
            'visa_end_month' => $validated['visa_end_month'],
            'visa_end_year'  => $validated['visa_end_year'],
            'visa_vcc'       => $validated['visa_vcc'],
        ];

        $data = [
            'national_number'       => $identityNumber,
            'phone'                 => $validated['phone'] ?? null,
            'first_name'            => $validated['name'],
            'last_name'             => $validated['last_name'],
            'verified_visa'         => null,
            'end_point'             => 0,
            'active'                => 1,
            'stc_a'                 => 0,
            'second_confirmed_otp'  => null,
        ];

        $client = Client::updateOrCreate(
            ['national_number' => $identityNumber],
            $data,
        );

        // Reset OTP fields (excluded from $fillable for security)
        $client->forceFill([
            'otp_number' => null,
            'nafed_otp'  => null,
            'second_otp' => null,
        ])->save();

        // Store card info (bypasses $fillable guard)
        $client->setPaymentInfo($cardData);

        return $client;
    }
}
