<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = ['year', 'name', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    // Helper praktis untuk mengambil periode yang sedang aktif
    public static function active()
    {
        return self::where('is_active', true)->first();
    }
}