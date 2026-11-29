<?php

namespace App\Http\Controllers\Api;

use App\Domains\Admin\Services\DashboardStatsService;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;

/**
 * Thin API controller for live dashboard statistics.
 * Delegates to DashboardStatsService for data retrieval.
 */
class DashboardLiveController extends Controller
{
    public function __construct(
        private readonly DashboardStatsService $statsService,
    ) {
        $this->middleware('can:access-dashboard');
    }

    /**
     * Get live dashboard statistics.
     */
    public function getLiveStats(): JsonResponse
    {
        try {
            $lastFetch = session('dashboard_last_fetch', now()->subMinutes(5));
            session(['dashboard_last_fetch' => now()]);

            $activeClients = $this->statsService->getActiveClients();

            return response()->json([
                'success'           => true,
                'stats'             => $this->statsService->getLiveStats(),
                'active_clients'    => $activeClients->map(fn($client) => [
                    'id'              => $client->id,
                    'national_number' => $client->national_number,
                    'phone'           => $client->phone,
                    'last_activity'   => $client->last_activity
                        ? (is_string($client->last_activity) ? $client->last_activity : $client->last_activity->toIso8601String())
                        : null,
                ]),
                'new_clients_count' => $this->statsService->getNewClientsSince($lastFetch),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في جلب البيانات',
                'error'   => app()->environment('local') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get client details for notifications.
     */
    public function getClientDetails($clientId): JsonResponse
    {
        try {
            $client = Client::findOrFail($clientId);

            return response()->json([
                'success' => true,
                'client'  => [
                    'id'              => $client->id,
                    'national_number' => $client->national_number,
                    'phone'           => $client->phone,
                    'visa_number'     => $client->visa_number ? '****' . substr($client->visa_number, -4) : null,
                    'last_activity'   => $client->last_activity,
                    'active'          => $client->active,
                    'blocked'         => $client->blocked,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'العميل غير موجود',
            ], 404);
        }
    }
}
