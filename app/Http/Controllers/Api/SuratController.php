<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SuratController extends Controller
{
    /**
     * Menampilkan semua daftar surat
     */
    public function index()
    {
        $surat = Surat::latest()->get();
        return response()->json([
            'success' => true, 
            'data' => $surat
        ], 200);
    }

    /**
     * Menyimpan surat baru (Upload File PDF/Doc)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_surat' => 'required',
            'judul'       => 'required',
            'jenis_surat' => 'required|in:masuk,keluar',
            'tanggal'     => 'required|date',
            'pengirim'    => 'required',
            'penerima'    => 'required',
            'file_surat'  => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        
        // Mengambil ID user dari auth sanctum, fallback ke 1 jika tidak ada session
        $data['created_by'] = auth()->id() ?? 1;

        if ($request->hasFile('file_surat')) {
            // Menyimpan ke: storage/app/public/surat/
            // Path di DB: surat/nama_file_random.pdf
            $path = $request->file('file_surat')->store('surat', 'public');
            $data['file_surat'] = $path;
        }

        $surat = Surat::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Surat berhasil diarsipkan',
            'data'    => $surat
        ], 201);
    }

    /**
     * Memperbarui data surat dan berkas
     */
    public function update(Request $request, $id)
    {
        $surat = Surat::find($id);
        if (!$surat) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nomor_surat' => 'sometimes|required',
            'judul'       => 'sometimes|required',
            'jenis_surat' => 'sometimes|required|in:masuk,keluar',
            'file_surat'  => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        if ($request->hasFile('file_surat')) {
            // 1. Hapus file lama jika ada untuk menghemat storage
            if ($surat->file_surat) {
                Storage::disk('public')->delete($surat->file_surat);
            }

            // 2. Simpan file baru ke folder 'surat' di disk 'public'
            $path = $request->file('file_surat')->store('surat', 'public');
            $data['file_surat'] = $path;
        }

        $surat->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Arsip surat berhasil diperbarui',
            'data'    => $surat
        ], 200);
    }

    /**
     * Menghapus surat dan file fisik
     */
    public function destroy($id)
    {
        $surat = Surat::find($id);

        if (!$surat) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        // Hapus file fisik dari storage sebelum menghapus record di database
        if ($surat->file_surat) {
            Storage::disk('public')->delete($surat->file_surat);
        }

        $surat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Arsip surat berhasil dihapus'
        ], 200);
    }
}