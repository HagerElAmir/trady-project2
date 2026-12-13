<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeContentSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function valueFor(string $key, array $default = []): array
    {
        $setting = static::where('key', $key)->first();

        return is_array($setting?->value) ? $setting->value : $default;
    }

    public static function setValue(string $key, array $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
