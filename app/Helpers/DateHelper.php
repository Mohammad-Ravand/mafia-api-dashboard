<?php

if (!function_exists('getJalaliDate')) {
    /**
     * Get current Jalali (Persian) date
     * Falls back to Gregorian if Jalali package is not available
     *
     * @param string $format Date format (default: 'Y/m/d')
     * @return string Formatted date string
     */
    function getJalaliDate(string $format = 'Y/m/d'): string
    {
        if (class_exists(\Morilog\Jalali\Jalalian::class)) {
            return \Morilog\Jalali\Jalalian::now()->format($format);
        }
        
        return \Carbon\Carbon::now()->format($format);
    }
}

if (!function_exists('getJalaliDateTime')) {
    /**
     * Get current Jalali (Persian) date and time
     * Falls back to Gregorian if Jalali package is not available
     *
     * @param string $format DateTime format (default: 'Y/m/d H:i:s')
     * @return string Formatted datetime string
     */
    function getJalaliDateTime(string $format = 'Y/m/d H:i:s'): string
    {
        if (class_exists(\Morilog\Jalali\Jalalian::class)) {
            return \Morilog\Jalali\Jalalian::now()->format($format);
        }
        
        return \Carbon\Carbon::now()->format($format);
    }
}
