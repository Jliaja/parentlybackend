<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MitraRumahSakit extends Model
{
    protected $table = 'mitra_rumah_sakit';

    protected $fillable = ['nama_rs', 'alamat', 'kontak_rs', 'kode_referral'];

    public function konsultasis(): HasMany
    {
        return $this->hasMany(Konsultasi::class, 'mitra_rs_id');
    }
}