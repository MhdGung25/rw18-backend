<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Surat;
use App\Models\Kegiatan;
use App\Models\Absensi;
use App\Models\Notulensi;
use Illuminate\Http\Request;
use Exception;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Kita bungkus dalam array stats
            $stats = [
                'total_anggota'   => Anggota::count() ?? 0,
                'total_surat'     => Surat::count() ?? 0,
                'total_kegiatan'  => Kegiatan::count() ?? 0,
                'total_absensi'   => Absensi::count() ?? 0,
                'total_notulensi' => Notulensi::count() ?? 0,
                
                // Statistik surat masuk vs keluar
                'surat_masuk'  => Surat::where('jenis_surat', 'masuk')->count() ?? 0,
                'surat_keluar' => Surat::where('jenis_surat', 'keluar')->count() ?? 0,

                // Ambil 5 kegiatan terbaru
                // CATATAN: Pastikan di model Kegiatan ada function penanggungJawab() atau penanggung_jawab_relasi()
                'kegiatan_terbaru' => Kegiatan::with('penanggungJawab') // Sesuaikan dengan nama method di Model
                                        ->latest()
                                        ->take(5)
                                        ->get(),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Data Statistik Dashboard Berhasil Dimuat',
                'data'    => $stats
            ], 200);
            
        } catch (Exception $e) {
            // Jika ada error (misal table belum ada atau typo kolom), akan muncul di sini
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dashboard',
                'error'   => $e->getMessage() // Ini akan membantu debug di console browser
            ], 500);
        }
    }
}