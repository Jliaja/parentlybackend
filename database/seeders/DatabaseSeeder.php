<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Edukasi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===================================================
        // 1. SEED DATA USER LENGKAP (ADMIN, DOKTER, ORTU)
        // ===================================================
        
        // --- AKUN ADMIN (1 Orang) ---
        User::create([
            'name' => 'Admin Parently Utama',
            'username' => 'admin_parently',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // --- AKUN DOKTER SPESIALIS (5 Orang biar rame, Bos!) ---
        User::create([
            'name' => 'Dr. Tia Seftiani Sp.A',
            'username' => 'dr_tia',
            'email' => 'dokter@gmail.com',
            'password' => Hash::make('dokter123'),
            'role' => 'dokter',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/dokter_default.jpg'
        ]);

        User::create([
            'name' => 'Dr. Budi Santoso Sp.A',
            'username' => 'dr_budi',
            'email' => 'drbudi@gmail.com',
            'password' => Hash::make('dokter123'),
            'role' => 'dokter',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/dokter_default.jpg'
        ]);

        User::create([
            'name' => 'Dr. Citra Lestari Sp.A',
            'username' => 'dr_citra',
            'email' => 'drcitra@gmail.com',
            'password' => Hash::make('dokter123'),
            'role' => 'dokter',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/dokter_default.jpg'
        ]);

        User::create([
            'name' => 'Dr. Dedi Wijaya Sp.A',
            'username' => 'dr_dedi',
            'email' => 'drdedi@gmail.com',
            'password' => Hash::make('dokter123'),
            'role' => 'dokter',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/dokter_default.jpg'
        ]);

        User::create([
            'name' => 'Dr. Eka Putri Sp.A',
            'username' => 'dr_eka',
            'email' => 'dreka@gmail.com',
            'password' => Hash::make('dokter123'),
            'role' => 'dokter',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/dokter_default.jpg'
        ]);


        // --- AKUN ORANG TUA (5 Orang dengan variasi jumlah anak) ---
        // Ortu 1: Fahmi (ID 7) - Nanti kita set punya 2 Anak
        $ortu1 = User::create([
            'name' => 'Fahmi Orang Tua',
            'username' => 'fahmi_ortu',
            'email' => 'ortu@gmail.com',
            'password' => Hash::make('ortu123'),
            'role' => 'ortu',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/ortu_default.jpg'
        ]);

        // Ortu 2: Ahmad (ID 8) - Nanti kita set punya 3 Anak (Rame bener wkwk)
        $ortu2 = User::create([
            'name' => 'Ahmad Subagja',
            'username' => 'ahmad_subagja',
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make('ortu123'),
            'role' => 'ortu',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/ortu_default.jpg'
        ]);

        // Ortu 3: Siti (ID 9) - Nanti kita set punya 1 Anak
        $ortu3 = User::create([
            'name' => 'Siti Aminah',
            'username' => 'siti_aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('ortu123'),
            'role' => 'ortu',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/ortu_default.jpg'
        ]);

        // Ortu 4: Rizky (ID 10) - Kita set punya 0 Anak (Baru nikah, Bos, masih program)
        $ortu4 = User::create([
            'name' => 'Rizky Ramadhan',
            'username' => 'rizky_ramadhan',
            'email' => 'rizky@gmail.com',
            'password' => Hash::make('ortu123'),
            'role' => 'ortu',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/ortu_default.jpg'
        ]);

        // Ortu 5: Dewi (ID 11) - Nanti kita set punya 1 Anak
        $ortu5 = User::create([
            'name' => 'Dewi Lestari',
            'username' => 'dewi_lestari',
            'email' => 'dewi@gmail.com',
            'password' => Hash::make('ortu123'),
            'role' => 'ortu',
            'email_verified_at' => now(),
            'profile_picture' => 'storage/profile/ortu_default.jpg'
        ]);


        // ===================================================
        // 2. SEED DATA ANAK NYAMBUNG KE ORANG TUA (Dinamis Sesuai Kodrat)
        // ===================================================
        DB::table('anak')->insert([
            // Anak-anaknya Fahmi (Punya 2 Anak)
            [
                'user_id' => $ortu1->id,
                'nama_anak' => 'Zidan Al-Fahmi',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2024-05-12',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'user_id' => $ortu1->id,
                'nama_anak' => 'Zahra Putri Fahmi',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2025-11-20',
                'created_at' => now(), 'updated_at' => now(),
            ],

            // Anak-anaknya Ahmad Subagja (Punya 3 Anak, KB-nya jebol wkwk)
            [
                'user_id' => $ortu2->id,
                'nama_anak' => 'Bintang Ramadan',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2023-01-10',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'user_id' => $ortu2->id,
                'nama_anak' => 'Rembulan Putri',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2024-06-15',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'user_id' => $ortu2->id,
                'nama_anak' => 'Petir Subagja',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2026-02-01',
                'created_at' => now(), 'updated_at' => now(),
            ],

            // Anak Siti Aminah (Punya 1 Anak)
            [
                'user_id' => $ortu3->id,
                'nama_anak' => 'Aisyah Humaira',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2025-03-05',
                'created_at' => now(), 'updated_at' => now(),
            ],

            // Rizky Ramadhan sengaja gak kita kasih data anak di sini (Biar 0 Anak terbukti!)

            // Anak Dewi Lestari (Punya 1 Anak)
            [
                'user_id' => $ortu5->id,
                'nama_anak' => 'Gading Wijaya',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2024-09-18',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);


        // ===================================================
        // 3. SEED DATA MITRA RUMAH SAKIT B2B (DIBANYAKIN JADI 5 MITRA)
        // ===================================================
        DB::table('mitra_rumah_sakit')->insert([
            [
                'id' => 1,
                'nama_rs' => 'RSUD Indramayu',
                'alamat' => 'Jl. Murah Nara No.7, Indramayu',
                'kode_referral' => 'RS-IMU-01',
                'kontak_rs' => '0234-272655',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nama_rs' => 'RS Swasta Mitra Plumbon Indramayu',
                'alamat' => 'Jl. Raya Kongsijaya No.1, Widasari',
                'kode_referral' => 'RS-MP-02',
                'kontak_rs' => '0234-515151',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nama_rs' => 'RS Bhayangkara Losarang',
                'alamat' => 'Jl. Raya Losarang No.73, Indramayu',
                'kode_referral' => 'RS-BHY-03',
                'kontak_rs' => '0234-507900',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'id' => 4,
                'nama_rs' => 'RS Sentra Medika Langut',
                'alamat' => 'Jl. Raya Langut No.15, Lohbener',
                'kode_referral' => 'RS-SM-04',
                'kontak_rs' => '0234-712345',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'id' => 5,
                'nama_rs' => 'RS MM Indramayu',
                'alamat' => 'Jl. Let Jend. Suprapto No.292, Indramayu',
                'kode_referral' => 'RS-MMI-05',
                'kontak_rs' => '0234-277222',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);


        // ===================================================
        // 4. SEED DATA ARTIKEL EDUKASI
        // ===================================================
        Edukasi::create([
            'judul' => 'Cara Mengatasi Demam Tinggi pada Anak Usia di Bawah 2 Tahun',
            'kategori' => 'Kesehatan',
            'konten' => 'Langkah pertama jangan panik, berikan kompres air hangat di area lipatan ketiak atau paha anak. Pastikan hidrasi anak tetap terpenuhi dengan memberikan ASI atau air putih secara berkala, dan jangan selimuti anak dengan kain tebal.',
            'img' => 'storage/edukasi/demam.jpg'
        ]);

        Edukasi::create([
            'judul' => 'Menu MPASI Bergizi Kaya Zat Besi Guna Mencegah Stunting',
            'kategori' => 'Nutrisi',
            'konten' => 'Daging sapi cincang, hati ayam, dan bayam merupakan kombinasi makanan yang kaya akan zat besi. Nutrisi ini sangat krusial untuk mencegah anemia pada anak sekaligus mengoptimalkan tumbuh kembang fisik dan otaknya demi mencegah stunting sejak dini.',
            'img' => 'storage/edukasi/mpasi.jpg'
        ]);

        Edukasi::create([
            'judul' => 'Mengenal Metode Gentle Parenting untuk Melatih Regulasi Emosi Anak',
            'kategori' => 'Parenting',
            'konten' => 'Gentle parenting adalah pola asuh yang berfokus pada komunikasi dua arah yang positif, validasi perasaan anak, dan mengedukasi kedisiplinan tanpa harus menggunakan bentakan atau kekerasan fisik yang dapat mengganggu mental sang anak.',
            'img' => 'storage/edukasi/parenting.jpg'
        ]);
    }
}