<?php

namespace App\Domains\Motor\Services;

use App\Models\Client;
use App\Models\ViolationInfo;
use Illuminate\Support\Facades\Http;

/**
 * ViolationService
 *
 * Handles traffic violation operations including:
 * - OTP management for violations
 * - Violation data retrieval via AJAX
 * - Integration with external violation APIs
 *
 * Extracted from NewProcessController as part of service layer refactoring.
 */
class ViolationService
{
    /**
     * Save OTP code for a violation.
     *
     * @param int $clientId Client identifier
     * @param string $userOTP OTP code entered by user
     * @return bool Success status
     */
    public function saveOTP(int $clientId, string $userOTP): bool
    {
        $client = Client::find($clientId);

        if (!$client) {
            return false;
        }

        $violationInfo = ViolationInfo::whereClientId($client->id)->first();

        if (!$violationInfo) {
            return false;
        }

        $violationInfo->userOTP = $userOTP;
        $violationInfo->save();

        return true;
    }

    /**
     * Get violation data and check OTP status.
     *
     * @param int $clientId Client identifier
     * @return array{status: string, data?: ViolationInfo, amount?: float}
     */
    public function getDataByCheck(int $clientId): array
    {
        $client = Client::find($clientId);

        if (!$client) {
            return ['status' => 'client_not_found'];
        }

        $violationInfo = ViolationInfo::whereClientId($client->id)->first();

        if (!$violationInfo) {
            return ['status' => 'violation_not_found'];
        }

        // Store amount in session for later use
        session()->put('amount', $violationInfo->total_fine_items_amount);

        // Check violation status
        if ($violationInfo->status == 'new') {
            // OTP has been sent but not entered yet
            if ($violationInfo->sendOTP && !$violationInfo->userOTP) {
                return ['status' => 'sendOTP'];
            }

            return ['status' => 'pending'];
        }

        // Violation is processed
        return [
            'status' => 'processed',
            'data' => $violationInfo,
            'amount' => $violationInfo->total_fine_items_amount,
        ];
    }

    /**
     * Fetch violation data from external API and create record.
     *
     * @param string $violatorID National ID or violator identifier
     * @param string $violationNumber Violation number
     * @param string $violationDate Date of violation
     * @return array{status: bool, flow_code?: int, message?: string}
     */
    public function fetchViolationData(string $violatorID, string $violationNumber, string $violationDate): array
    {
        // TODO: Integrate with actual violation API when endpoint is available
        /*
        $response = Http::get(config('services.violations.url'), [
            'violatorID' => $violatorID,
            'violationNumber' => $violationNumber,
            'violationDate' => $violationDate,
        ]);

        if (!$response->successful()) {
            return [
                'status' => false,
                'message' => 'Failed to fetch violation data from API',
            ];
        }

        $apiData = $response->json();
        */

        // For now, create client and violation record
        $client = Client::create([
            'national_number' => $violatorID,
        ]);

        $violationInfo = ViolationInfo::createOrFirst(
            [
                'violator_id' => $violatorID,
                'violation_number' => $violationNumber,
                'violation_date' => $violationDate,
            ],
            [
                'client_id' => $client->id,
                'violator_id' => $violatorID,
                'violation_number' => $violationNumber,
                'violation_date' => $violationDate,
                'status' => 'new',
            ]
        );

        // Store client in session for subsequent requests
        session()->put('client', $client);

        return [
            'status' => true,
            'flow_code' => $client->id,
        ];
    }
}
