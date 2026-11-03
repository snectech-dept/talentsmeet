<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    // Helper to get a setting value
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function isStageRegistrationOpen(): bool
    {
        $val = self::get('stage_registration_active', '1');
        return $val === '1' || $val === 1 || $val === true;
    }

    public static function isNonStageRegistrationOpen(): bool
    {
        $val = self::get('non_stage_registration_active', '1');
        return $val === '1' || $val === 1 || $val === true;
    }

    public static function isIdCardDownloadOpen(): bool
    {
        $val = self::get('id_card_download_active', '1');
        return $val === '1' || $val === 1 || $val === true;
    }
}
