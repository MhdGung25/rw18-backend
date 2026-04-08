<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DokumentasiController extends Controller
{
    /**
     * Menampilkan semua daftar dokumentasi
     */
    public function index()
    {
        // Mengambil data dokumentasi beserta relasi kegiatan
        $dokumentasi = Dokumentasi::with('kegiatan')->latest()->get();
        return response()->json([
            'success' => true,
            'data'    => $dokumentasi
        ], 200);
    }

    /**
     * Menyimpan dokumentasi baru (Upload Foto)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'file_foto'   => 'required|image|mimes:jpeg,png,jpg|max:2048', // Nama input dari Frontend
            'keterangan'  => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        // Simpan file ke storage/app/public/dokumentasi
        $path = $request->file('file_foto')->store('dokumentasi', 'public');

        $dokumen = Dokumentasi::create([
            'kegiatan_id' => $request->kegiatan_id,
            'foto'        => $path, // DISAMAKAN: kolom DB anda adalah 'foto'
            'keterangan'  => $request->keterangan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumentasi berhasil ditambahkan',
            'data'    => $dokumen->load('kegiatan')
        ], 201);
    }

    /**
     * Menampilkan detail satu dokumentasi
     */
    public function show($id)
    {
        $dokumen = Dokumentasi::with('kegiatan')->find($id);

        if (!$dokumen) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $dokumen], 200);
    }

    /**
     * Memperbarui dokumentasi
     */
    public function update(Request $request, $id)
    {
        $dokumen = Dokumentasi::find($id);

        if (!$dokumen) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $request->validate([
            'kegiatan_id' => 'sometimes|exists:kegiatan,id',
            'file_foto'   => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan'  => 'nullable|string'
        ]);

        if ($request->hasFile('file_foto')) {
            // Hapus foto lama jika ada
            if ($dokumen->foto) {
                Storage::disk('public')->delete($dokumen->foto);
            }

            // Simpan foto baru
            $path = $request->file('file_foto')->store('dokumentasi', 'public');
            $dokumen->foto = $path; // Gunakan kolom 'foto'
        }

        $dokumen->kegiatan_id = $request->kegiatan_id ?? $dokumen->kegiatan_id;
        $dokumen->keterangan = $request->keterangan ?? $dokumen->keterangan;
        $dokumen->save();

        return response()->json([
            'success' => true,
            'message' => 'Dokumentasi berhasil diperbarui',
            'data'    => $dokumen->load('kegiatan')
        ]);
    }

    /**
     * Menghapus dokumentasi
     */
    public function destroy($id)
    {
        $dokumen = Dokumentasi::find($id);

        if (!$dokumen) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        // Hapus file fisik
        if ($dokumen->foto) {
            Storage::disk('public')->delete($dokumen->foto);
        }

        $dokumen->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumentasi berhasil dihapus'
        ], 200);
    }
}