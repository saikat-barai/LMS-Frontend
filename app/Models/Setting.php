<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    public const CACHE_KEY = 'site_settings_map_v1';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Clear cached settings whenever a record changes.
     */
    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(function (): void {
            Cache::forget(self::CACHE_KEY);
        });
    }

    /**
     * Default platform settings aligned with existing UI defaults.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Zihad Academy',
            'site_tagline' => 'Modern Online Learning Platform',
            'site_description' => 'Zihad Academy is a modern online learning platform with interactive live classes, smart notes, model exams, and guidance from expert mentors.',
            'site_logo' => 'assets/frontend/images/Z Academy Glossy Purple Logo.png',
            'site_favicon' => '',
            'support_phone' => '+880 1700-000000',
            'support_hours' => '10 AM – 10 PM',
            'support_email' => 'support@zihadacademy.com',
            'whatsapp_number' => '',
            'office_address' => 'House 14, Road 07, Dhanmondi, Dhaka-1205, Bangladesh',
            'facebook_url' => '',
            'youtube_url' => '',
            'instagram_url' => '',
            'linkedin_url' => '',
            'footer_copyright' => 'Zihad Academy. All rights reserved.',
        ];
    }

    /**
     * Retrieve all settings merged with defaults.
     *
     * @return array<string, string>
     */
    public static function allMap(): array
    {
        $defaults = self::defaults();

        if (! Schema::hasTable('settings')) {
            return $defaults;
        }

        /** @var array<string, ?string> $stored */
        $stored = Cache::rememberForever(self::CACHE_KEY, function (): array {
            return self::query()
                ->pluck('value', 'key')
                ->all();
        });

        $merged = $defaults;
        foreach ($stored as $key => $value) {
            if ($value !== null) {
                $merged[$key] = $value;
            }
        }

        if (trim((string) ($merged['site_name'] ?? '')) === '') {
            $merged['site_name'] = $defaults['site_name'];
        }
        if (trim((string) ($merged['site_logo'] ?? '')) === '') {
            $merged['site_logo'] = $defaults['site_logo'];
        }

        return $merged;
    }

    /**
     * Get a single setting value with optional fallback.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        $map = self::allMap();

        if (array_key_exists($key, $map) && $map[$key] !== '') {
            return $map[$key];
        }

        return $default;
    }

    /**
     * Persist multiple settings in a single batch and refresh cache.
     *
     * @param  array<string, ?string>  $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            self::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value !== null ? trim((string) $value) : null]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Resolve public URL for the configured logo image.
     */
    public static function logoUrl(): string
    {
        $path = self::getValue('site_logo', 'assets/frontend/images/Z Academy Glossy Purple Logo.png');

        return asset($path ?: 'assets/frontend/images/Z Academy Glossy Purple Logo.png');
    }

    /**
     * Resolve public URL for the configured favicon, if uploaded.
     */
    public static function faviconUrl(): ?string
    {
        $path = self::getValue('site_favicon');

        return $path ? asset($path) : null;
    }
}
