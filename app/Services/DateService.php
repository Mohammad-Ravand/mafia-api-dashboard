<?php

namespace App\Services;

/**
 * Date Service
 *
 * Provides date-related functionality using helper functions
 */
class DateService
{
    /**
     * Get current date in Jalali format
     *
     * @param  string  $format  Date format (default: 'Y/m/d')
     * @return string Formatted Jalali date
     */
    public function getCurrentDate(string $format = 'Y/m/d'): string
    {
        return getJalaliDate($format);
    }

    /**
     * Get current date and time in Jalali format
     *
     * @param  string  $format  DateTime format (default: 'Y/m/d H:i:s')
     * @return string Formatted Jalali datetime
     */
    public function getCurrentDateTime(string $format = 'Y/m/d H:i:s'): string
    {
        return getJalaliDateTime($format);
    }

    /**
     * Get current time in specified format
     *
     * @param  string  $format  Time format (default: 'H:i:s')
     * @return string Formatted time
     */
    public function getCurrentTime(string $format = 'H:i:s'): string
    {
        return getJalaliDateTime($format);
    }
}
