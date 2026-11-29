<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Paths Configuration
    |--------------------------------------------------------------------------
    |
    | هذا الملف يحتوي على جميع المسارات المستخدمة في التطبيق لتسهيل الإدارة
    | وتجنب مشاكل 404 عند تغيير البيئة (محلي/إنتاج)
    |
    */

    // البيئة الحالية
    'environment' => env('APP_ENV', 'production'),

    // المسارات الأساسية
    'base_url' => env('APP_URL', 'http://127.0.0.1:8000'),
    'asset_url' => env('ASSET_URL', env('APP_URL', 'http://127.0.0.1:8000')),

    // مسارات API الخارجية
    'api' => [
        'nafath' => env('NAFATH_API_URL', 'https://api.nafath.sa'),
        'timeout' => env('API_TIMEOUT', 30), // seconds
        'retry_times' => env('API_RETRY_TIMES', 3),
    ],

    // مسارات الأصول (Assets)
    'assets' => [
        'frontend' => '/frontend/assets',
        'images' => '/images',
        'css' => '/css',
        'js' => '/js',
    ],

    // مسارات الملفات المرفوعة
    'uploads' => [
        'services' => '/images/services',
        'settings' => '/images/settings',
        'clients' => '/uploads/clients',
    ],

    // إعدادات CDN (للإنتاج)
    'cdn' => [
        'enabled' => env('CDN_ENABLED', false),
        'url' => env('CDN_URL', ''),
    ],

    // التحقق من وجود الملفات
    'check_files' => env('CHECK_FILE_EXISTS', true),

    // Fallback للأصول المفقودة
    'fallback' => [
        'image' => '/images/placeholder.png',
        'avatar' => '/images/default-avatar.png',
    ],

];
