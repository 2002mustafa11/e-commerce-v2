<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public $timestamps = true;

    // إمكانية الوصول للقيمة مباشرة
    public static function get($key, $default = null)
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    // إمكانية التحديث أو الإنشاء
    public static function set($key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}

