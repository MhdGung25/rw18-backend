<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index() {
        return response()->json([
            'success' => true,
            'data'    => Kegiatan::with('penanggungJawab')->latest()->get()
        ]);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nama_kegiatan'    => 'required|string',
            'tanggal'          => 'required|date',
            'lokasi'           => 'required|string',
            'penanggung_jawab' => 'required|exists:anggota,id',
            'deskripsi'        => 'nullable|string',
        ]);

        $kegiatan = Kegiatan::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Berhasil disimpan!',
            'data'    => $kegiatan
        ], 201);
    }

    public function show($id) {
        $kegiatan = Kegiatan::with('penanggungJawab')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $kegiatan]);
    }

    public function update(Request $request, $id) {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Berhasil diperbarui!',
            'data'    => $kegiatan
        ]);
    }

    public function destroy($id) {
        Kegiatan::destroy($id);
        return response()->json(['success' => true, 'message' => 'Berhasil dihapus']);
    }
}