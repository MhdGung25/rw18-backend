<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    // 1. Ambil Semua Data (Sudah sesuai dengan tampilan tabel frontend)
    public function index()
    {
        $data = Absensi::with('anggota')->orderBy('tanggal', 'desc')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar Absensi Berhasil Diambil',
            'data'    => $data
        ], 200);
    }

    // 2. Tambah Data (Sesuai dengan field di database: tanggal, keterangan, uploaded_by, file_pdf, foto)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal'     => 'required|date',
            'keterangan'  => 'required|in:Hadir,Izin,Sakit,Alfa', // Validasi status sesuai dropdown frontend
            'uploaded_by' => 'required|exists:anggota,id',
            'file_pdf'    => 'nullable|mimes:pdf|max:2048',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi Gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            $input = $request->only(['tanggal', 'keterangan', 'uploaded_by']);

            // Simpan PDF jika ada
            if ($request->hasFile('file_pdf')) {
                $input['file_pdf'] = $request->file('file_pdf')->store('absensi/pdf', 'public');
            }

            // Simpan Foto jika ada
            if ($request->hasFile('foto')) {
                $input['foto'] = $request->file('foto')->store('absensi/foto', 'public');
            }

            $absensi = Absensi::create($input);

            return response()->json([
                'success' => true,
                'message' => 'Absensi Berhasil Disimpan',
                'data'    => $absensi->load('anggota')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    // 3. Ambil Detail
    public function show($id)
    {
        $absensi = Absensi::with('anggota')->find($id);
        if (!$absensi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $absensi], 200);
    }

    /**
     * 4. Update Data 
     * PENTING: Karena Frontend mengirimkan FormData dengan '_method' => 'PUT', 
     * Laravel akan mengenali ini sebagai request POST di route tetapi diproses sebagai PUT di controller.
     */
    public function update(Request $request, $id)
    {
        $absensi = Absensi::find($id);
        if (!$absensi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'tanggal'     => 'sometimes|required|date',
            'keterangan'  => 'sometimes|required|in:Hadir,Izin,Sakit,Alfa',
            'uploaded_by' => 'sometimes|required|exists:anggota,id',
            'file_pdf'    => 'nullable|mimes:pdf|max:2048',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        // Ambil input teks saja
        $input = $request->only(['tanggal', 'keterangan', 'uploaded_by']);

        // Logika Update File PDF: Hapus yang lama jika ada upload baru
        if ($request->hasFile('file_pdf')) {
            if ($absensi->file_pdf) {
                Storage::disk('public')->delete($absensi->file_pdf);
            }
            $input['file_pdf'] = $request->file('file_pdf')->store('absensi/pdf', 'public');
        }

        // Logika Update Foto: Hapus yang lama jika ada upload baru
        if ($request->hasFile('foto')) {
            if ($absensi->foto) {
                Storage::disk('public')->delete($absensi->foto);
            }
            $input['foto'] = $request->file('foto')->store('absensi/foto', 'public');
        }

        $absensi->update($input);

        return response()->json([
            'success' => true,
            'message' => 'Absensi Berhasil Diperbarui',
            'data'    => $absensi->load('anggota')
        ], 200);
    }

    // 5. Hapus Data
    public function destroy($id)
    {
        $absensi = Absensi::find($id);
        if (!$absensi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        // Pastikan file fisik terhapus dari folder storage/app/public
        if ($absensi->file_pdf) {
            Storage::disk('public')->delete($absensi->file_pdf);
        }
        
        if ($absensi->foto) {
            Storage::disk('public')->delete($absensi->foto);
        }

        $absensi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Absensi Berhasil Dihapus'
        ], 200);
    }
}