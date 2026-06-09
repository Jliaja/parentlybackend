<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. TABEL USERS UTAMA PARENTLY
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('username')->unique(); 
            $table->string('email')->unique();
            
            // --- KOLOM BARU HASIL SINKRONISASI CONTROLLER ---
            $table->string('nomer_hp', 20)->unique()->nullable(); 
            $table->string('otp')->nullable(); 
            $table->timestamp('otp_expired_at')->nullable(); 
            
            // TAMBAHAN SPEK DEWA DARI CUKI: Status Akun Dokter/User
            // Default 1 artinya aktif. Kalau 0 berarti ditangguhkan/dipecat halus
            $table->tinyInteger('is_active')->default(1); 
            // ------------------------------------------------
            
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->text('address')->nullable(); 
            $table->string('profile_picture')->nullable(); 
            $table->enum('role', ['admin', 'dokter', 'ortu'])->default('ortu');
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. TABEL RESET PASSWORD TOKENS
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. TABEL SESSIONS 
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};