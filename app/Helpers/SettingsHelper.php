<?php

namespace App\Helpers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsHelper
{
    /**
     * Get settings value by key or all settings
     */
    public static function get($key = null, $default = null)
    {
        $settings = Cache::remember('app_settings', 3600, function () {
            return Setting::first() ?? new Setting();
        });

        if ($key) {
            return $settings->$key ?? $default;
        }

        return $settings;
    }

    /**
     * Clear settings cache (called when settings are updated)
     */
    public static function clearCache()
    {
        Cache::forget('app_settings');
    }

    /**
     * Get logo URL
     */
    public static function logoUrl()
    {
        $settings = self::get();
        return $settings->logo ? asset('storage/' . $settings->logo) : null;
    }

    /**
     * Get favicon URL
     */
    public static function faviconUrl()
    {
        $settings = self::get();
        return $settings->favicon ? asset('storage/' . $settings->favicon) : null;
    }

    /**
     * Get site name
     */
    public static function siteName()
    {
        return self::get('site_name', 'Sentinel Capital');
    }

    /**
     * Get contact email
     */
    public static function contactEmail()
    {
        return self::get('contact_email');
    }

    /**
     * Get contact phone
     */
    public static function contactPhone()
    {
        return self::get('contact_phone');
    }

    /**
     * Get contact address
     */
    public static function contactAddress()
    {
        return self::get('contact_address');
    }

    /**
     * Check if maintenance mode is enabled
     */
    public static function isMaintenanceMode()
    {
        return self::get('maintenance_mode', false);
    }
}
