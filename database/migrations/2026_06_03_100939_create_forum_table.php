<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Ortu penanya
            $table->foreignId('dokter_id')->nullable()->constrained('users')->onDelete('cascade'); // Dokter yang jawab
            $table->text('pertanyaan');
            $table->text('jawaban')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum');
    }
};