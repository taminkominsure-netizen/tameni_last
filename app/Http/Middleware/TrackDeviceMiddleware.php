<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\DeviceTrackingService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Track Device Middleware
 *
 * Automatically tracks visitor sessions and page views
 *
 * @author BCare Development Team
 */
class TrackDeviceMiddleware
{
    protected DeviceTrackingService $deviceTracking;

    public function __construct(DeviceTrackingService $deviceTracking)
    {
        $this->deviceTracking = $deviceTracking;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for admin routes and API routes
        if ($request->is('super_admin/*') || $request->is('api/*')) {
            return $next($request);
        }

        // Get or create session ID from cookie
        $sid = $request->cookie('visitor_sid');

        if (!$sid) {
            // Will be handled by JavaScript on client side
            return $next($request);
        }

        try {
            // Track page view
            $data = [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'current_page' => $request->path(),
                'referrer' => $request->header('Referer'),
            ];

            $session = $this->deviceTracking->getOrCreateSession($sid, $data);

            // Track PAGE_VIEW event
            $this->deviceTracking->trackEvent(
                $session->id,
                'PAGE_VIEW',
                'page_viewed',
                $request->fullUrl()
            );

            // Share session with views
            view()->share('visitorSession', $session);
        } catch (\Exception $e) {
            // Log error but don't block request
            \Log::error('Device tracking failed', [
                'error' => $e->getMessage(),
                'sid' => $sid,
            ]);
        }

        return $next($request);
    }
}
