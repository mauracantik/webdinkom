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

    /**
     * Menghitung total skor dari kategori berbobot yang sudah disetujui (Approved)
     */
    public function getTotalScoreAttribute(): float
    {
        return (float) $this->submissions()
            ->where('status', 'approved')
            ->whereHas('category', function ($query) {
                $query->where('is_scored', true)->where('is_active', true);
            })
            ->join('categories', 'submissions.category_id', '=', 'categories.id')
            ->sum('categories.weight');
    }
    public function posts()
{
    return $this->hasMany(OpdPost::class);
}
}