<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // bukti_transfer udah gua apus dari sini biar database lu makin enteng
    protected $fillable = [
        'user_id', 
        'dokter_id', 
        'konsultasi_id', 
        'jadwal', 
        'status', 
        'admin_note'
    ];

    // Hubungan tetep aman gak ada yang berubah
    public function ortu() { 
        return $this->belongsTo(User::class, 'user_id'); 
    }
    
    public function dokter() { 
        return $this->belongsTo(User::class, 'dokter_id'); 
    }
}