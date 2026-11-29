<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;

/**
 * Maintenance Controller
 *
 * Handles system maintenance operations:
 * - Cache clearing
 * - Notification management
 *
 * All routes require authentication.
 */
class MaintenanceController extends Controller
{
    /**
     * Constructor - ensure authentication
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Clear all application caches
     *
     * Clears: cache, config, routes, views
     *
     * @return JsonResponse
     */
    public function clearCache(): JsonResponse
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return response()->json([
            'message' => 'Caches cleared and storage linked successfully!',
            'success' => true
        ]);
    }

    /**
     * Delete all notifications
     *
     * Truncates the notifications table and resets auto-increment.
     *
     * @return RedirectResponse
     */
    public function deleteAllNotifications(): RedirectResponse
    {
        // Delete all notifications and reset auto-increment
        Notification::truncate();

        return redirect()
            ->back()
            ->with('status', 'All notifications have been deleted.');
    }
}
