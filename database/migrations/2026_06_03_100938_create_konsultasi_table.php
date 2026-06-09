<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Ortu
            $table->foreignId('dokter_id')->constrained('users')->onDelete('cascade'); // Dokter
            $table->foreignId('mitra_rs_id')->nullable()->constrained('mitra_rumah_sakit')->onDelete('set null'); // Rujukan fisik B2B
            $table->string('bukti_transfer')->nullable(); // Path struk transfer palsu
            $table->enum('status_pembayaran', ['unpaid', 'pending', 'paid'])->default('unpaid');
            $table->enum('status_konsultasi', ['active', 'closed'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};