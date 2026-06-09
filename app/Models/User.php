<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name', 
        'email',
        'username', 
        'password', 
        'role',          
        'profile_picture', // NGIKUTIN MIGRATION LU
        'nomer_hp',
        'address',         // NGIKUTIN MIGRATION LU (address, bukan alamat)
        'mitra_rs_id',     
        'email_verified_at'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    public function anak(): HasMany
    {
        return $this->hasMany(Anak::class, 'user_id');
    }

    public function konsultasiOrtu(): HasMany
    {
        return $this->hasMany(Konsultasi::class, 'user_id');
    }

    public function konsultasiDokter(): HasMany
    {
        return $this->hasMany(Konsultasi::class, 'dokter_id');
    }
    public function mitraRs() {
    return $this->belongsTo(MitraRumahSakit::class, 'mitra_rs_id'); // Hubungin tabel users ke mitra_rumah_sakit
}
}