<?php

namespace App\Domains\Payment\Actions;

use App\Domains\Payment\DTO\PaymentRequestDTO;
use App\Domains\Payment\DTO\PaymentResponseDTO;
use App\Domains\Payment\Events\PaymentFailed;
use App\Domains\Payment\Events\PaymentInitiated;
use App\Infrastructure\Integrations\Contracts\PaymentGatewayContract;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Initiate Payment Action
 *
 * Handles payment initiation with transaction management
 */
class InitiatePayment
{
    public function __construct(
        private readonly PaymentGatewayContract $gateway,
    ) {}

    public function execute(PaymentRequestDTO $request, Client $client): PaymentResponseDTO
    {
        try {
            return DB::transaction(function () use ($request, $client) {
                // Initiate payment with gateway
                $response = $this->gateway->initiate($request);

                if (!$response->success) {
                    Log::error('Payment initiation failed', [
                        'client_id' => $client->id,
                        'amount' => $request->amount,
                        'error' => $response->errorMessage,
                    ]);

                    // Dispatch failure event
                    event(new PaymentFailed(
                        $client,
                        $request->transactionId ?? 'unknown',
                        $response->errorMessage ?? 'Unknown error',
                        $response->rawResponse ?? []
                    ));

                    return $response;
                }

                // Dispatch success event
                event(new PaymentInitiated(
                    $client,
                    $response->transactionId,
                    $request->amount,
                    $request->currency
                ));

                // Log successful initiation
                Log::info('Payment initiated', [
                    'client_id' => $client->id,
                    'transaction_id' => $response->transactionId,
                    'amount' => $request->amount,
                ]);

                return $response;
            });
        } catch (\Exception $e) {
            Log::error('Payment initiation exception', [
                'client_id' => $client->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return PaymentResponseDTO::failure('Payment initiation failed: ' . $e->getMessage());
        }
    }
}
