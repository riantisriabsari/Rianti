<?php

namespace App\Http\Controllers\Api;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PeminjamanResource;
use Illuminate\Support\Facades\Validator;


class PeminjamanController extends Controller
{
    /**
     * Tampilkan semua data peminjaman (dengan pagination)
     */
    public function index()
    {
      //get all bukus
        $peminjamans = Peminjaman::with('Siswa', 'Buku')->latest()->paginate(5);

        return new PeminjamanResource(true, 'List Data Peminjamans', $peminjamans);
    }


    
    /**
     * Simpan data peminjaman baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
           'siswa_id'          => 'required',
            'buku_id'        => 'required',
            'tgl_pinjam'        => 'required',
            'tgl_kembali'         => 'required',
            'status'    => 'required',
           
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $peminjaman = Peminjaman::create($request->all());

        return new PeminjamanResource(true, 'Data Peminjaman Berhasil Ditambahkan!', $peminjaman);
    }

    /**
     * Tampilkan detail peminjaman berdasarkan ID
     */
    public function show($id)
    {
         //find buku by ID
        $buku = Siswa::with('Siswa', 'Buku')->find($id);

        $peminjaman = Peminjaman::find($id);

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Data Peminjaman Tidak Ditemukan',
            ], 404);
        }

        return new PeminjamanResource(true, 'Detail Data Peminjaman', $peminjaman);
    }

    /**
     * Update data peminjaman berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
           'siswa_id'          => 'required',
            'buku_id'        => 'required',
            'tgl_pinjam'        => 'required',
            'tgl_kembali'         => 'required',
            'status'    => 'required',
          
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $peminjaman = Peminjaman::find($id);

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Data Peminjaman Tidak Ditemukan',
            ], 404);
        }

        $peminjaman->update($request->all());

        return new PeminjamanResource(true, 'Data Peminjaman Berhasil Diubah!', $peminjaman);
    }

    /**
     * Hapus data peminjaman berdasarkan ID
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::find($id);

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Data Peminjaman Tidak Ditemukan',
            ], 404);
        }

        $peminjaman->delete();

        return new PeminjamanResource(true, 'Data Peminjaman Berhasil Dihapus!', null);

   
    }
}
