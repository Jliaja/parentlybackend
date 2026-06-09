<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_rumah_sakit', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rs');
            $table->string('alamat');
            $table->string('kontak_rs');
            $table->string('kode_referral')->unique(); // Untuk pencatatan rujukan komisi B2B
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_rumah_sakit');
    }
};