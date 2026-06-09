<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anak extends Model
{
    protected $table = 'anak'; // Paksa pake nama tunggal

    protected $fillable = ['user_id', 'nama_anak', 'jenis_kelamin', 'tanggal_lahir'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tumbuhKembangs(): HasMany
    {
        return $this->hasMany(TumbuhKembang::class, 'anak_id');
    }
}