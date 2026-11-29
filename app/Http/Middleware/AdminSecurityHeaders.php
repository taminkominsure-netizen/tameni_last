<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Get security headers from config
        $headers = config('admin-security.security_headers', []);

        // Apply each header
        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        // Content Security Policy
        if (config('admin-security.csp.enabled')) {
            $cspDirectives = config('admin-security.csp.directives', []);
            $csp = $this->buildCSP($cspDirectives);
            $response->headers->set('Content-Security-Policy', $csp);
        }

        // Force HTTPS in production
        if (config('admin-security.force_https') && !$request->secure() && app()->environment('production')) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        return $response;
    }

    /**
     * Build Content Security Policy string from directives array
     */
    protected function buildCSP(array $directives): string
    {
        $csp = [];

        foreach ($directives as $directive => $sources) {
            $csp[] = $directive . ' ' . implode(' ', (array) $sources);
        }

        return implode('; ', $csp);
    }
}
