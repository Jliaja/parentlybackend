<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baby_logs', function (Blueprint $table) {
            $table->id();
            // Menyambungkan langsung ke tabel 'anak' tunggal punya lu bos
            $table->foreignId('anak_id')->constrained('anak')->onDelete('cascade'); 
            $table->enum('tipe', ['susu', 'popok']); 
            $table->string('detail')->nullable(); // Contoh: 'ASI 100ml' atau 'Pup/Pipis'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baby_logs');
    }
};