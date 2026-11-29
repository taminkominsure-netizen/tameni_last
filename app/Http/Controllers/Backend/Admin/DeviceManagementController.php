<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserDevice;
use App\Services\DeviceManagementService;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;

class DeviceManagementController extends Controller
{
    protected DeviceManagementService $deviceService;

    public function __construct(DeviceManagementService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    /**
     * Display all devices with filters
     */
    public function index(Request $request)
    {
        try {
            $filters = [
                'status' => $request->get('status', 'all'),
                'search' => $request->get('search'),
            ];

            $devices = $this->deviceService->getAllDevices($filters);
            $statistics = $this->deviceService->getStatistics();
            $platformStats = $this->deviceService->getDevicesByPlatform();
            $browserStats = $this->deviceService->getDevicesByBrowser();

            return view('admin.devices.index', compact(
                'devices',
                'statistics',
                'platformStats',
                'browserStats',
                'filters'
            ));
        } catch (\Throwable $th) {
            return redirect()->back()->with('danger', __('messages.errors.server_error'));
        }
    }

    /**
     * Show device details
     */
    public function show(int $id)
    {
        try {
            $device = UserDevice::with('owner')->findOrFail($id);
            
            return view('admin.devices.show', compact('device'));
        } catch (\Throwable $th) {
            return redirect()->route('super_admin.devices.index')
                ->with('danger', __('messages.errors.not_found'));
        }
    }

    /**
     * Block a device (AJAX)
     */
    public function block(int $id)
    {
        try {
            $this->deviceService->blockDevice($id);

            return response()->json([
                'success' => true,
                'message' => __('messages.devices.device_blocked_successfully'),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => __('messages.errors.server_error'),
            ], 500);
        }
    }

    /**
     * Unblock a device (AJAX)
     */
    public function unblock(int $id)
    {
        try {
            $this->deviceService->unblockDevice($id);

            return response()->json([
                'success' => true,
                'message' => __('messages.devices.device_unblocked_successfully'),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => __('messages.errors.server_error'),
            ], 500);
        }
    }

    /**
     * Delete a device (AJAX)
     */
    public function destroy(int $id)
    {
        try {
            $this->deviceService->deleteDevice($id);

            return response()->json([
                'success' => true,
                'message' => __('messages.devices.device_deleted_successfully'),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => __('messages.errors.server_error'),
            ], 500);
        }
    }

    /**
     * Get statistics (AJAX for dashboard widgets)
     */
    public function statistics()
    {
        try {
            $stats = $this->deviceService->getStatistics();
            $platformStats = $this->deviceService->getDevicesByPlatform();
            $browserStats = $this->deviceService->getDevicesByBrowser();

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'platforms' => $platformStats,
                    'browsers' => $browserStats,
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => __('messages.errors.server_error'),
            ], 500);
        }
    }
}
