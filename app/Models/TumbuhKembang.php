<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TumbuhKembang extends Model
{
    protected $table = 'tumbuh_kembang';

    protected $fillable = ['anak_id', 'berat_badan', 'tinggi_badan', 'lingkar_kepala', 'status_gizi'];

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }
}