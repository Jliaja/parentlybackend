<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('milestone_trackers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('anak')->onDelete('cascade');
            $table->string('kategori_umur'); // Contoh: '0-3 Bulan', '3-6 Bulan', dll
            $table->string('nama_perkembangan'); // Contoh: 'Bisa angkat kepala mandiri'
            $table->boolean('is_checked')->default(false); // Status udah bisa atau belum
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('milestone_trackers');
    }
};