<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

/**
 * BCare Locale Controller
 * 
 * Handles language switching functionality for the insurance platform.
 * Supports seamless switching between Arabic (RTL) and English (LTR).
 */
class LocaleController extends Controller
{
    /**
     * Available locales
     */
    protected $availableLocales = ['ar', 'en'];

    /**
     * Switch application locale
     * 
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch(string $locale)
    {
        // Validate locale
        if (!in_array($locale, $this->availableLocales)) {
            return $this->respondWithError('Invalid locale', $locale);
        }

        // Store in session
        Session::put('locale', $locale);
        Session::put('locale_changed_at', now()->timestamp);

        // Store in cookie (30 days)
        cookie()->queue(cookie('locale', $locale, 43200)); // 30 days

        // Log locale change
        \Log::info('Locale switched', [
            'locale' => $locale,
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        // Get previous URL or redirect to home
        $previousUrl = url()->previous();
        $redirectUrl = $this->updateUrlLocale($previousUrl, $locale);

        // Flash success message
        $message = $locale === 'ar' 
            ? 'تم تغيير اللغة بنجاح إلى العربية' 
            : 'Language changed successfully to English';
        
        Session::flash('locale_changed', $message);

        return Redirect::to($redirectUrl);
    }

    /**
     * Get current locale information
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCurrent()
    {
        $currentLocale = app()->getLocale();
        $isRTL = in_array($currentLocale, ['ar', 'he', 'fa', 'ur']);

        return response()->json([
            'success' => true,
            'data' => [
                'locale' => $currentLocale,
                'direction' => $isRTL ? 'rtl' : 'ltr',
                'is_rtl' => $isRTL,
                'available_locales' => $this->getAvailableLocales(),
                'locale_name' => $this->getLocaleName($currentLocale),
            ],
        ]);
    }

    /**
     * Get all available locales
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailable()
    {
        return response()->json([
            'success' => true,
            'data' => $this->getAvailableLocales(),
        ]);
    }

    /**
     * Update URL with new locale prefix
     * 
     * @param string $url
     * @param string $locale
     * @return string
     */
    protected function updateUrlLocale(string $url, string $locale): string
    {
        $parsed = parse_url($url);
        $path = $parsed['path'] ?? '/';

        // Remove existing locale prefix
        foreach ($this->availableLocales as $availableLocale) {
            if (str_starts_with($path, "/{$availableLocale}/") || $path === "/{$availableLocale}") {
                $path = preg_replace("#^/{$availableLocale}#", '', $path);
                break;
            }
        }

        // Ensure path starts with /
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        // Add new locale prefix
        $path = "/{$locale}" . ($path === '/' ? '' : $path);

        // Rebuild URL
        $newUrl = ($parsed['scheme'] ?? 'http') . '://' . ($parsed['host'] ?? request()->getHost());
        
        // Add port if present
        if (isset($parsed['port'])) {
            $newUrl .= ':' . $parsed['port'];
        }
        
        $newUrl .= $path;

        if (isset($parsed['query'])) {
            $newUrl .= '?' . $parsed['query'];
        }

        return $newUrl;
    }

    /**
     * Get available locales with metadata
     * 
     * @return array
     */
    protected function getAvailableLocales(): array
    {
        return [
            [
                'code' => 'ar',
                'name' => 'العربية',
                'native_name' => 'العربية',
                'direction' => 'rtl',
                'flag' => '🇸🇦',
                'country' => 'Saudi Arabia',
            ],
            [
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'direction' => 'ltr',
                'flag' => '🇬🇧',
                'country' => 'United Kingdom',
            ],
        ];
    }

    /**
     * Get locale display name
     * 
     * @param string $locale
     * @return string
     */
    protected function getLocaleName(string $locale): string
    {
        $names = [
            'ar' => 'العربية',
            'en' => 'English',
        ];

        return $names[$locale] ?? $locale;
    }

    /**
     * Respond with error
     * 
     * @param string $message
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function respondWithError(string $message, string $locale)
    {
        \Log::warning('Invalid locale attempt', [
            'locale' => $locale,
            'ip' => request()->ip(),
        ]);

        return Redirect::back()->with('error', $message);
    }
}
