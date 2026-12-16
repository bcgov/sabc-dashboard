<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    public const DEFAULTS = [
        'ministry_name' => 'Ministry of Post-Secondary Education and Future Skills',
    ];

    protected $fillable = ['key', 'value', 'uid', 'modified_by'];

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('site_settings'));
    }

    public static function allMap(): array
    {
        try {
            $rows = self::pluck('value', 'key')->all();
        } catch (\Throwable $e) {
            $rows = [];
        }

        return array_merge(self::DEFAULTS, $rows);
    }

    public static function getValue(string $key, ?string $default = null): string
    {
        $map = self::allMap();

        return (string) ($map[$key] ?? $default ?? self::DEFAULTS[$key] ?? '');
    }
}
