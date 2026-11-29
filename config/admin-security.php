<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Production Hardening Configuration
    |--------------------------------------------------------------------------
    |
    | Security configuration for admin panel in production environment
    |
    */

    // Force HTTPS in production
    'force_https' => env('ADMIN_FORCE_HTTPS', true),

    // Disable debug mode
    'debug' => env('APP_DEBUG', false),

    // Session Configuration
    'session' => [
        'lifetime' => env('ADMIN_SESSION_LIFETIME', 480), // 8 hours
        'expire_on_close' => env('ADMIN_SESSION_EXPIRE_ON_CLOSE', false),
        'encrypt' => true,
        'http_only' => true,
        'secure' => env('ADMIN_SESSION_SECURE', true), // HTTPS only
        'same_site' => 'strict', // CSRF protection
    ],

    // Cookie Configuration
    'cookie' => [
        'secure' => env('ADMIN_COOKIE_SECURE', true), // HTTPS only
        'http_only' => true,
        'same_site' => 'strict',
        'encrypt' => true,
    ],

    // Content Security Policy (CSP)
    // Disabled in local dev — CSP rejects IPv6 [::1] literals (Vite binds to ::1)
    'csp' => [
        'enabled' => env('ADMIN_CSP_ENABLED', env('APP_ENV') !== 'local'),
        'directives' => [
            'default-src' => ["'self'"],
            'script-src' => ["'self'", "'unsafe-inline'", 'cdn.jsdelivr.net'],
            'style-src' => ["'self'", "'unsafe-inline'"],
            'img-src' => ["'self'", 'data:', 'https:'],
            'font-src' => ["'self'", 'data:'],
            'connect-src' => [
                "'self'",
                'ws://' . env('VITE_REVERB_HOST', 'localhost') . ':' . env('VITE_REVERB_PORT', '8080'),
                'wss://' . env('VITE_REVERB_HOST', 'localhost') . ':' . env('VITE_REVERB_PORT', '8080'),
            ],
            'frame-ancestors' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
        ],
    ],

    // Rate Limiting
    'rate_limit' => [
        'enabled' => env('ADMIN_RATE_LIMIT_ENABLED', true),

        // Login attempts
        'login' => [
            'max_attempts' => 5,
            'decay_minutes' => 15,
        ],

        // API requests
        'api' => [
            'max_attempts' => 60,
            'decay_minutes' => 1,
        ],

        // Dashboard requests
        'dashboard' => [
            'max_attempts' => 120,
            'decay_minutes' => 1,
        ],
    ],

    // IP Whitelisting
    'ip_whitelist' => [
        'enabled' => env('ADMIN_IP_WHITELIST_ENABLED', false),
        'allowed_ips' => explode(',', env('ADMIN_ALLOWED_IPS', '')),
    ],

    // Two-Factor Authentication
    '2fa' => [
        'enabled' => env('ADMIN_2FA_ENABLED', true),
        'required_for_super_admin' => true,
    ],

    // Security Headers
    'security_headers' => [
        'X-Frame-Options' => 'DENY',
        'X-Content-Type-Options' => 'nosniff',
        'X-XSS-Protection' => '1; mode=block',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'geolocation=(), microphone=(), camera=()',
        'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
    ],

    // Audit Logging
    'audit' => [
        'enabled' => true,
        'log_channel' => env('ADMIN_AUDIT_LOG_CHANNEL', 'admin'),
        'retention_days' => 365, // Keep logs for 1 year
    ],

    // Password Requirements
    'password' => [
        'min_length' => 12,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_special_chars' => true,
        'expiry_days' => 90, // Force password change every 90 days
    ],

];
