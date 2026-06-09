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
        Schema::table('users', function (Blueprint $table) {
            // 1. Tambahin kolom mitra_rs_id setelah kolom role
            // Pake nullable() karena admin dan ortu gak punya RS Mitra
            if (!Schema::hasColumn('users', 'mitra_rs_id')) {
                $table->unsignedBigInteger('mitra_rs_id')->nullable()->after('role');
                
                // 2. Bikin Foreign Key biar datanya nge-link ke tabel mitra_rumah_sakit
                // onDelete('set null') artinya kalau RS dihapus, akun dokter gak ikut kehapus, cuma kolom RS-nya jadi kosong
                $table->foreign('mitra_rs_id')
                      ->references('id')
                      ->on('mitra_rumah_sakit')
                      ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign key dan kolomnya kalau di-rollback
            $table->dropForeign(['mitra_rs_id']);
            $table->dropColumn('mitra_rs_id');
        });
    }
};