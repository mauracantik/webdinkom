<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Opd extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_opd',
        'nama_opd',
        'kategori',
        'website',
        'medsos',
        'kontak',
        'email',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(ComplianceNotification::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(OpdPost::class);
    }

    public function getTotalScoreAttribute(): float
    {
        return (float) $this->submissions()
            ->where('submissions.status', 'approved')
            ->join('indicators', 'submissions.indicator_id', '=', 'indicators.id')
            ->sum('indicators.weight');
    }
}