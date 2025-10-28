<?php

namespace App\Http\Controllers\Api;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\SiswaResource;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
{
    /**
     * Tampilkan semua data siswa (dengan pagination)
     */
    public function index()
    {
        $siswas = Siswa::latest()->paginate(5);
        return new SiswaResource(true, 'List Data Siswa', $siswas);
    }

    /**
     * Simpan data siswa baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
            'nis'           => 'required',
            'kelas'         => 'required',
            'no_hp'         => 'required',
            'email'         => 'required|email',
            'tempat_lahir'  => 'required',
            'tgl_lahir'     => 'required|date',
            'alamat'        => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $siswa = Siswa::create($request->all());

        return new SiswaResource(true, 'Data Siswa Berhasil Ditambahkan!', $siswa);
    }

    /**
     * Tampilkan detail siswa berdasarkan ID
     */
    public function show($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan',
            ], 404);
        }

        return new SiswaResource(true, 'Detail Data Siswa', $siswa);
    }

    /**
     * Update data siswa berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
            'nis'           => 'required',
            'kelas'         => 'required',
            'no_hp'         => 'required',
            'email'         => 'required|email',
            'tempat_lahir'  => 'required',
            'tgl_lahir'     => 'required|date',
            'alamat'        => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan',
            ], 404);
        }

        $siswa->update($request->all());

        return new SiswaResource(true, 'Data Siswa Berhasil Diubah!', $siswa);
    }

    /**
     * Hapus data siswa berdasarkan ID
     */
    public function destroy($id)
    {
        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data Siswa Tidak Ditemukan',
            ], 404);
        }

        $siswa->delete();

        return new SiswaResource(true, 'Data Siswa Berhasil Dihapus!', null);
    }
}
