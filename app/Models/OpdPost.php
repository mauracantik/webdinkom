<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpdPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'opd_id',
        'platform',
        'title',
        'url',
        'points',
        'posted_at',
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }
}