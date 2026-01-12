<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OpenSpout\Reader\ODS\Helper\SettingsHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_description',
        'logo',
        'favicon',
        'contact_email',
        'contact_phone',
        'contact_address',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'footer_text',
        'terms_conditions',
        'privacy_policy',
        'primary_color',
        'secondary_color',
        'maintenance_mode',
    ];

    protected $casts = [
        'maintenance_mode' => 'boolean',
    ];

    /**
     * Get the singleton instance of settings
     */
    public static function getSettings()
    {
        return static::first() ?? static::create([]);
    }

    /**
     * Get logo URL
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /**
     * Get favicon URL
     */
    public function getFaviconUrlAttribute()
    {
        return $this->favicon ? asset('storage/' . $this->favicon) : null;
    }

    /**
     * Clear cache when settings are updated
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($setting) {
            \App\Helpers\SettingsHelper::clearCache();
        });

        static::updated(function ($setting) {
            \App\Helpers\SettingsHelper::clearCache();
        });
    }
}
