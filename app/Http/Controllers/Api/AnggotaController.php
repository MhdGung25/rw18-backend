<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class AnggotaController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data'    => Anggota::latest()->get()
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'    => 'required|string|max:255',
            'jabatan' => 'required|string',
            'status'  => 'required|in:aktif,nonaktif',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $anggota = Anggota::create($request->all());
            return response()->json(['success' => true, 'data' => $anggota], 201);
        } catch (Exception $e) {
            // Ini akan memunculkan pesan error spesifik jika gagal
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $anggota = Anggota::findOrFail($id);
            $anggota->update($request->all());
            return response()->json(['success' => true, 'data' => $anggota], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal update: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
{
    try {
        $anggota = Anggota::find($id);

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.'
            ], 404);
        }

        // Cek apakah anggota punya data di tabel lain (Foreign Key Constraint)
        // Jika ada, hapus relasinya dulu atau beri pesan error
        $anggota->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil dihapus.'
        ], 200);

    } catch (\Illuminate\Database\QueryException $e) {
        // Ini menangkap error jika data masih dipakai di tabel Absensi/Surat dll
        return response()->json([
            'success' => false,
            'message' => 'Gagal hapus! Anggota ini masih terikat dengan data Absensi, Surat, atau Notulensi.'
        ], 500);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Internal Server Error: ' . $e->getMessage()
        ], 500);
    }
}
}