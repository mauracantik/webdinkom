<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'opd_id',
        'category_id',
        'indicator_id',
        'link_url',
        'notes_opd',
        'status',
        'verified_by',
        'rejection_reason',
        'verified_at',
    ];

    /**
     * Relasi ke Indicator
     */
    public function indicator()
    {
        return $this->belongsTo(Indicator::class);
    }

    /**
     * Relasi ke OPD
     */
    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    /**
     * Relasi ke Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Admin yang memverifikasi berkas (Penyebab Error)
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}