<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\SecurityService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Check Device Block Middleware
 *
 * Blocks requests from banned devices
 *
 * @author BCare Development Team
 */
class CheckDeviceBlockMiddleware
{
    protected SecurityService $security;

    public function __construct(SecurityService $security)
    {
        $this->security = $security;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for admin routes
        if ($request->is('super_admin/*')) {
            return $next($request);
        }

        $ip = $request->ip();
        $fingerprint = null;

        // Try to get fingerprint from session/cookie
        $sid = $request->cookie('visitor_sid');
        if ($sid) {
            $session = \App\Models\VisitorSession::where('sid', $sid)->first();
            if ($session) {
                $fingerprint = $session->fingerprint;
            }
        }

        // Check if device is blocked
        if ($this->isDeviceBlocked($ip, $fingerprint)) {
            return response()->view('errors.device-blocked', [
                'ip' => $ip,
                'message' => 'تم حظر جهازك من الوصول إلى هذا النظام',
            ], 403);
        }

        return $next($request);
    }

    /**
     * Check if device is blocked
     *
     * @param string $ip
     * @param string|null $fingerprint
     * @return bool
     */
    protected function isDeviceBlocked(string $ip, ?string $fingerprint): bool
    {
        return \App\Models\DeviceBlock::where(function ($query) use ($ip, $fingerprint) {
                $query->where('ip', $ip);
                if ($fingerprint) {
                    $query->orWhere('fingerprint', $fingerprint);
                }
            })
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }
}
