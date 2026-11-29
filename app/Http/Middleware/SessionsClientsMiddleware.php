<?php

namespace App\Http\Middleware;

use App\Models\ClientSession;
use Closure;
use Illuminate\Http\Request;

/**
 * Track visitor sessions by updating the sessions_clints table.
 *
 * Throttled: writes to the DB at most once every 5 minutes per session
 * to avoid unnecessary database load on every single request.
 */
class SessionsClientsMiddleware
{
    /** Minimum interval (in minutes) between DB writes for the same session. */
    private const THROTTLE_MINUTES = 5;

    public function handle(Request $request, Closure $next)
    {
        $sessionId = session()->getId();

        // Only update if we haven't written recently
        $cacheKey = 'session_track:' . $sessionId;

        if (!cache()->has($cacheKey)) {
            ClientSession::updateOrCreate(
                ['session_id' => $sessionId],
                ['session_id' => $sessionId, 'last_seen' => now()]
            );

            cache()->put($cacheKey, true, now()->addMinutes(self::THROTTLE_MINUTES));
        }

        return $next($request);
    }
}
