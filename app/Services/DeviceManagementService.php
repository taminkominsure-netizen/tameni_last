<?php

namespace App\Services;

use App\Models\UserDevice;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;

class DeviceManagementService
{
    /**
     * Track current device from request
     */
    public function trackDevice(Request $request, $owner): UserDevice
    {
        $fingerprint = $this->generateFingerprint($request);
        $deviceData = $this->extractDeviceData($request);

        $device = UserDevice::updateOrCreate(
            [
                'owner_type' => get_class($owner),
                'owner_id' => $owner->id,
                'fingerprint' => $fingerprint,
            ],
            array_merge($deviceData, [
                'last_seen_at' => now(),
                'last_seen' => now(),
            ])
        );

        // Set first_seen_at if this is a new device
        if ($device->wasRecentlyCreated) {
            $device->update(['first_seen_at' => now()]);
            
            // Log new device detection
            Log::info('New device detected', [
                'owner' => get_class($owner) . '#' . $owner->id,
                'device_id' => $device->id,
                'ip' => $deviceData['ip'],
                'platform' => $deviceData['platform'],
            ]);
        }

        return $device;
    }

    /**
     * Generate unique device fingerprint
     */
    public function generateFingerprint(Request $request): string
    {
        $components = [
            $request->userAgent(),
            $request->header('Accept-Language'),
            $request->header('Accept-Encoding'),
        ];

        return hash('sha256', implode('|', array_filter($components)));
    }

    /**
     * Extract device data from request
     */
    protected function extractDeviceData(Request $request): array
    {
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        $platform = $agent->platform();
        $platformVersion = $agent->version($platform);
        $browser = $agent->browser();
        $browserVersion = $agent->version($browser);

        return [
            'device_id' => $request->header('X-Device-ID'),
            'ip' => $request->ip(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'platform' => $platform . ($platformVersion ? ' ' . $platformVersion : ''),
            'browser' => $browser . ($browserVersion ? ' ' . $browserVersion : ''),
            'location' => $this->getLocationFromIp($request->ip()),
        ];
    }

    /**
     * Get location from IP (placeholder - integrate with IP geolocation service)
     */
    protected function getLocationFromIp(string $ip): ?string
    {
        // For localhost
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return 'Localhost';
        }
        
        // TODO: Integrate with ipinfo.io or ip-api.com
        // Example: $response = Http::get("http://ip-api.com/json/{$ip}");
        // return $response->json()['city'] . ', ' . $response->json()['country'];
        
        return 'Saudi Arabia'; // Default
    }

    /**
     * Get all devices for a user
     */
    public function getUserDevices($owner)
    {
        return UserDevice::where('owner_type', get_class($owner))
            ->where('owner_id', $owner->id)
            ->orderBy('last_seen_at', 'desc')
            ->get();
    }

    /**
     * Get all devices (Admin view)
     */
    public function getAllDevices($filters = [])
    {
        $query = UserDevice::with('owner')->orderBy('last_seen_at', 'desc');

        // Filter by status
        if (isset($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        // Search
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('ip', 'like', "%{$search}%")
                  ->orWhere('platform', 'like', "%{$search}%")
                  ->orWhere('browser', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return $query->paginate(20);
    }

    /**
     * Block a device
     */
    public function blockDevice(int $deviceId): bool
    {
        $device = UserDevice::findOrFail($deviceId);
        
        Log::warning('Device blocked', [
            'device_id' => $deviceId,
            'owner' => $device->owner_type . '#' . $device->owner_id,
            'ip' => $device->ip,
        ]);

        return $device->block();
    }

    /**
     * Unblock a device
     */
    public function unblockDevice(int $deviceId): bool
    {
        $device = UserDevice::findOrFail($deviceId);
        
        Log::info('Device unblocked', [
            'device_id' => $deviceId,
            'owner' => $device->owner_type . '#' . $device->owner_id,
        ]);

        return $device->unblock();
    }

    /**
     * Delete a device
     */
    public function deleteDevice(int $deviceId): bool
    {
        $device = UserDevice::findOrFail($deviceId);
        
        Log::info('Device deleted', [
            'device_id' => $deviceId,
            'owner' => $device->owner_type . '#' . $device->owner_id,
        ]);

        return $device->delete();
    }

    /**
     * Get device statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_devices' => UserDevice::count(),
            'active_devices' => UserDevice::where('status', 'active')->count(),
            'blocked_devices' => UserDevice::blocked()->count(),
            'recent_devices' => UserDevice::recentlySeen(7)->count(),
            'inactive_devices' => UserDevice::where('status', 'inactive')->count(),
        ];
    }

    /**
     * Get devices by platform
     */
    public function getDevicesByPlatform(): array
    {
        return UserDevice::selectRaw('
            CASE 
                WHEN platform LIKE "%Windows%" THEN "Windows"
                WHEN platform LIKE "%Mac%" OR platform LIKE "%iOS%" THEN "Apple"
                WHEN platform LIKE "%Android%" THEN "Android"
                WHEN platform LIKE "%Linux%" THEN "Linux"
                ELSE "Other"
            END as platform_group,
            COUNT(*) as count
        ')
        ->groupBy('platform_group')
        ->pluck('count', 'platform_group')
        ->toArray();
    }

    /**
     * Get devices by browser
     */
    public function getDevicesByBrowser(): array
    {
        return UserDevice::selectRaw('
            CASE 
                WHEN browser LIKE "%Chrome%" THEN "Chrome"
                WHEN browser LIKE "%Firefox%" THEN "Firefox"
                WHEN browser LIKE "%Safari%" THEN "Safari"
                WHEN browser LIKE "%Edge%" THEN "Edge"
                ELSE "Other"
            END as browser_group,
            COUNT(*) as count
        ')
        ->groupBy('browser_group')
        ->pluck('count', 'browser_group')
        ->toArray();
    }
}
