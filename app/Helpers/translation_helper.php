<?php

/**
 * BCare Translation Helper Functions
 * 
 * Helper functions for easy translation management in the BCare application
 */

if (!function_exists('trans')) {
    /**
     * Translate the given message
     * 
     * @param string $key Translation key (e.g., 'messages.login')
     * @param array $replace Replacement values
     * @param string|null $locale Specific locale to use
     * @return string Translated text
     */
    function trans($key, $replace = [], $locale = null)
    {
        return __($key, $replace, $locale);
    }
}

if (!function_exists('t')) {
    /**
     * Shorthand translation helper
     * 
     * @param string $key Translation key without 'messages.' prefix
     * @param array $replace Replacement values
     * @param string|null $locale Specific locale to use
     * @return string Translated text
     * 
     * Usage: t('login') instead of __('messages.login')
     */
    function t($key, $replace = [], $locale = null)
    {
        return __('messages.' . $key, $replace, $locale);
    }
}

if (!function_exists('current_lang')) {
    /**
     * Get the current application locale
     * 
     * @return string Current locale (e.g., 'ar', 'en')
     */
    function current_lang()
    {
        return app()->getLocale();
    }
}

if (!function_exists('is_rtl')) {
    /**
     * Check if current language is RTL (Right-to-Left)
     * 
     * @return bool True if current language is RTL
     */
    function is_rtl()
    {
        return in_array(current_lang(), ['ar', 'he', 'fa', 'ur']);
    }
}

if (!function_exists('lang_dir')) {
    /**
     * Get language direction (rtl or ltr)
     * 
     * @return string 'rtl' or 'ltr'
     */
    function lang_dir()
    {
        return is_rtl() ? 'rtl' : 'ltr';
    }
}

if (!function_exists('switch_lang_url')) {
    /**
     * Generate URL for switching language
     * 
     * @param string $lang Target language code
     * @return string URL with language parameter
     */
    function switch_lang_url($lang = 'en')
    {
        return url()->current() . '?lang=' . $lang;
    }
}

if (!function_exists('format_date_locale')) {
    /**
     * Format date according to current locale
     * 
     * @param string|Carbon\Carbon $date Date to format
     * @param string $format Date format
     * @return string Formatted date
     */
    function format_date_locale($date, $format = 'd/m/Y')
    {
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }
        
        if (current_lang() === 'ar') {
            // Arabic locale formatting
            return $date->locale('ar')->translatedFormat($format);
        }
        
        return $date->format($format);
    }
}

if (!function_exists('trans_choice_custom')) {
    /**
     * Custom pluralization for Arabic/English
     * 
     * @param string $key Translation key
     * @param int $count Number for pluralization
     * @param array $replace Replacement values
     * @return string Translated and pluralized text
     */
    function trans_choice_custom($key, $count, $replace = [])
    {
        return trans_choice($key, $count, array_merge(['count' => $count], $replace));
    }
}

if (!function_exists('get_all_langs')) {
    /**
     * Get all available languages
     * 
     * @return array Available languages
     */
    function get_all_langs()
    {
        return [
            'ar' => 'العربية',
            'en' => 'English',
        ];
    }
}

if (!function_exists('trans_insurance_type')) {
    /**
     * Translate insurance type
     * 
     * @param string $type Insurance type
     * @return string Translated insurance type
     */
    function trans_insurance_type($type)
    {
        $types = [
            'vehicle' => t('vehicleInsurance'),
            'vehical' => t('vehical'),
            'health' => t('healthInsurance'),
            'medical' => t('medical'),
            'malpractice' => t('medicalMalpractice'),
            'malpractices' => t('malpractices'),
            'travel' => t('travelInsurance'),
        ];
        
        return $types[strtolower($type)] ?? $type;
    }
}

if (!function_exists('trans_status')) {
    /**
     * Translate status
     * 
     * @param string $status Status value
     * @return string Translated status
     */
    function trans_status($status)
    {
        $statuses = [
            'active' => t('active'),
            'inactive' => t('inactive'),
            'expired' => t('expired'),
            'new' => t('new'),
            'draft' => t('draft'),
            'completed' => t('completed'),
            'cancelled' => t('cancelled'),
            'pending' => t('pending'),
            'paid' => t('paid'),
            'failed' => t('failed'),
            'approved' => t('approved'),
            'rejected' => t('rejected'),
            'under_review' => t('underReview'),
            'processed' => t('processed'),
        ];
        
        return $statuses[strtolower($status)] ?? $status;
    }
}
