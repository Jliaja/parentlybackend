<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users'); // Ortu
        $table->foreignId('dokter_id')->constrained('users'); // Dokter
        $table->foreignId('konsultasi_id')->nullable()->constrained('konsultasi'); // Relasi sesi
        $table->dateTime('jadwal');
        $table->string('bukti_transfer')->nullable();
        $table->enum('status', ['unpaid', 'paid', 'verified', 'confirmed', 'rejected'])->default('unpaid');
        $table->text('admin_note')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
