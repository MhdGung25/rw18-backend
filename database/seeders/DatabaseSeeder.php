<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Anggota;
use App\Models\Absensi;
use App\Models\Surat;
use App\Models\Notulensi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --- 1. ISI TABEL USERS (Untuk Login Ke Sistem) ---
        User::create([
            'nama'     => 'Agung P.',
            'username' => 'admin',
            'password' => Hash::make('password123'), // Gunakan ini untuk login
        ]);

        // --- 2. ISI TABEL ANGGOTA (Untuk Manajemen Struktur) ---
        $adminAnggota = Anggota::create([
            'nama'    => 'Agung P.',
            'jabatan' => 'Admin Sekretariat',
            'status'  => 'aktif',
        ]);

        Anggota::create([
            'nama'    => 'Budi Santoso',
            'jabatan' => 'Bendahara',
            'status'  => 'aktif',
        ]);

        // --- 3. ISI DATA PENDUKUNG (Agar Dashboard Tidak Kosong) ---
        
        // Data Absensi
        Absensi::create([
            'tanggal'     => '2026-04-08',
            'keterangan'  => 'Rapat Rutin Bulanan',
            'uploaded_by' => $adminAnggota->id,
        ]);

        // Data Surat
        Surat::create([
            'nomor_surat' => '001/RT01/IV/2026',
            'judul'       => 'Undangan Rapat',
            'jenis_surat' => 'keluar',
            'file_surat'  => 'surat_undangan.pdf',
            'tanggal'     => now(),
            'pengirim'    => 'Sekretariat',
            'penerima'    => 'Warga RT 01',
            'created_by'  => $adminAnggota->id,
        ]);

        // Data Notulensi
        Notulensi::create([
            'judul'       => 'Notulen Rapat Bulanan',
            'isi'         => 'Pembahasan kerja bakti hari Minggu.',
            'tanggal'     => now(),
            'tempat'      => 'Sekretariat RW 18',
            'dibuat_oleh' => $adminAnggota->id,
        ]);
    }
}