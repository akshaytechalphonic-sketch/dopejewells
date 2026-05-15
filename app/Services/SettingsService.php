<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    protected $cacheKey = 'app_settings';

    /**
     * Get a setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $settings = $this->getAllSettings();
        return $settings[$key] ?? $default;
    }

    /**
     * Get all settings from cache or database
     *
     * @return array
     */
    public function getAllSettings()
    {
        return Cache::rememberForever($this->cacheKey, function () {
            try {
                return Setting::pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    /**
     * Set a setting value
     *
     * @param string $key
     * @param mixed $value
     * @param string $group
     * @param string $type
     * @param bool $is_public
     * @return \App\Models\Setting
     */
    public function set($key, $value, $group = 'general', $type = 'text', $is_public = false)
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
                'group' => $group,
                'type' => $type,
                'is_public' => $is_public
            ]
        );

        $this->forgetCache();
        return $setting;
    }

    /**
     * Clear the settings cache
     *
     * @return void
     */
    public function forgetCache()
    {
        Cache::forget($this->cacheKey);
    }
}
