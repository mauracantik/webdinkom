<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'weight',
        'is_scored',
        'deadline',
        'is_active',
    ];

    public function indicators(): HasMany
    {
        return $this->hasMany(Indicator::class);
    }

    // Tambahkan relasi submissions di sini
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
    public function period()
{
    return $this->belongsTo(Period::class);
}

}