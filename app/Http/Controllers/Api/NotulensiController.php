<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notulensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotulensiController extends Controller
{
    // Ambil semua daftar notulensi
    public function index()
    {
        $notulensi = Notulensi::with('penulis')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar Notulensi Berhasil Diambil',
            'data'    => $notulensi
        ], 200);
    }

    // Simpan data notulensi baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul'       => 'required|string|max:255',
            'isi'         => 'required',
            'tanggal'     => 'required|date',
            'tempat'      => 'required',
            'dibuat_oleh' => 'required|exists:anggota,id', 
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi Gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $notulensi = Notulensi::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Notulensi Berhasil Disimpan',
            'data'    => $notulensi->load('penulis')
        ], 201);
    }

    // Ambil detail satu notulensi
    public function show($id)
    {
        $notulensi = Notulensi::with('penulis')->find($id);

        if (!$notulensi) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $notulensi
        ], 200);
    }

    // Update notulensi (Edit)
    public function update(Request $request, $id)
    {
        $notulensi = Notulensi::find($id);

        if (!$notulensi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul'       => 'sometimes|required|string|max:255',
            'isi'         => 'sometimes|required',
            'tanggal'     => 'sometimes|required|date',
            'tempat'      => 'sometimes|required',
            'dibuat_oleh' => 'sometimes|required|exists:anggota,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $notulensi->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Notulensi Berhasil Diperbarui',
            'data'    => $notulensi->load('penulis')
        ], 200);
    }

    // Menghapus notulensi
    public function destroy($id)
    {
        $notulensi = Notulensi::find($id);

        if (!$notulensi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $notulensi->delete();
        return response()->json([
            'success' => true,
            'message' => 'Notulensi Berhasil Dihapus'
        ], 200);
    }
}