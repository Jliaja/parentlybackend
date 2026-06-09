<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = ['user_id', 'dokter_id', 'mitra_rs_id', 'bukti_transfer', 'status_pembayaran', 'status_konsultasi'];

    public function ortu(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function mitraRs(): BelongsTo
    {
        return $this->belongsTo(MitraRumahSakit::class, 'mitra_rs_id');
    }
}