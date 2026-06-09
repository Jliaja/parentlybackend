<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nama tabel murni 'tumbuh_kembang'
        Schema::create('tumbuh_kembang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('anak')->onDelete('cascade'); // Nembak ke tabel 'anak'
            $table->float('berat_badan'); 
            $table->float('tinggi_badan'); 
            $table->float('lingkar_kepala'); 
            $table->string('status_gizi')->nullable(); // Dihitung otomatis lewat IMT di Controller nanti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tumbuh_kembang');
    }
};