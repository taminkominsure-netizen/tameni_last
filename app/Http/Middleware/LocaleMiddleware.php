<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * BCare Localization Middleware
 * 
 * Handles language detection and application for the insurance platform.
 * Supports Arabic (ar) and English (en) with RTL/LTR direction switching.
 * 
 * Priority Order:
 * 1. URL parameter (?lang=en)
 * 2. Route prefix (/en/...)
 * 3. Session stored preference
 * 4. Browser Accept-Language header
 * 5. Default: Arabic (ar)
 */
class LocaleMiddleware
{
    /**
     * Available locales configuration
     */
    protected $availableLocales = ['ar', 'en'];
    protected $defaultLocale = 'ar';
    
    /**
     * RTL languages
     */
    protected $rtlLanguages = ['ar', 'he', 'fa', 'ur'];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip locale/direction handling for Filament admin panel (it has its own)
        if ($request->is('admin*') || $request->is('livewire/update')) {
            return $next($request);
        }
        
        // 1. Check URL parameter (?lang=en)
        if ($request->has('lang')) {
            $locale = $request->get('lang');
            if ($this->isValidLocale($locale)) {
                $this->setLocale($locale);
                Session::put('locale', $locale);
                
                // Redirect to clean URL without ?lang parameter
                if ($request->getQueryString()) {
                    $query = $request->query();
                    unset($query['lang']);
                    return redirect($request->url() . ($query ? '?' . http_build_query($query) : ''));
                }
            }
        }
        
        // 2. Check route prefix (/en/... or /ar/...)
        $segment = $request->segment(1);
        if ($this->isValidLocale($segment)) {
            $this->setLocale($segment);
            Session::put('locale', $segment);
        }
        // 3. Check session
        elseif (Session::has('locale')) {
            $locale = Session::get('locale');
            if ($this->isValidLocale($locale)) {
                $this->setLocale($locale);
            }
        }
        // 4. Check browser preference
        elseif ($browserLocale = $this->getBrowserLocale($request)) {
            $this->setLocale($browserLocale);
            Session::put('locale', $browserLocale);
        }
        // 5. Use default
        else {
            $this->setLocale($this->defaultLocale);
        }
        
        // Set HTML direction (RTL/LTR)
        $currentLocale = App::getLocale();
        $direction = in_array($currentLocale, $this->rtlLanguages) ? 'rtl' : 'ltr';
        
        // Share with views
        view()->share('locale', $currentLocale);
        view()->share('direction', $direction);
        view()->share('isRTL', $direction === 'rtl');
        
        // Add custom header for API responses
        $response = $next($request);
        
        if ($response instanceof Response) {
            $response->headers->set('Content-Language', $currentLocale);
            $response->headers->set('X-Locale', $currentLocale);
            $response->headers->set('X-Direction', $direction);
        }
        
        return $response;
    }

    /**
     * Set application locale
     */
    protected function setLocale(string $locale): void
    {
        App::setLocale($locale);
        
        // Set Laravel's date locale for Carbon
        if ($locale === 'ar') {
            setlocale(LC_TIME, 'ar_SA.UTF-8', 'ar_SA', 'Arabic_Saudi Arabia.UTF-8');
        } else {
            setlocale(LC_TIME, 'en_US.UTF-8', 'en_US', 'English_United States.UTF-8');
        }
        
        // Set timezone (Saudi Arabia)
        date_default_timezone_set('Asia/Riyadh');
    }

    /**
     * Check if locale is valid
     */
    protected function isValidLocale(?string $locale): bool
    {
        return $locale && in_array($locale, $this->availableLocales);
    }

    /**
     * Get locale from browser Accept-Language header
     */
    protected function getBrowserLocale(Request $request): ?string
    {
        $browserLocales = $request->getLanguages();
        
        foreach ($browserLocales as $browserLocale) {
            // Extract language code (e.g., 'en-US' -> 'en')
            $locale = strtolower(substr($browserLocale, 0, 2));
            
            if ($this->isValidLocale($locale)) {
                return $locale;
            }
        }
        
        return null;
    }
}
