<?php

namespace App\Http\Controllers\Api;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\KategoriResource;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    /**
     * Tampilkan semua data kategori (dengan pagination)
     */
    public function index()
    {
        $kategoris = Kategori::latest()->paginate(5);
        return new KategoriResource(true, 'List Data Kategori', $kategoris);
    }

    /**
     * Simpan data kategori baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
           
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $kategori = Kategori::create($request->all());

        return new KategoriResource(true, 'Data Kategori Berhasil Ditambahkan!', $kategori);
    }

    /**
     * Tampilkan detail kategori berdasarkan ID
     */
    public function show($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Data Kategori Tidak Ditemukan',
            ], 404);
        }

        return new KategoriResource(true, 'Detail Data Kategori', $kategori);
    }

    /**
     * Update data kategori berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
           
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Data Kategori Tidak Ditemukan',
            ], 404);
        }

        $kategori->update($request->all());

        return new KategoriResource(true, 'Data Kategori Berhasil Diubah!', $kategori);
    }

    /**
     * Hapus data kategori berdasarkan ID
     */
    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Data Kategori Tidak Ditemukan',
            ], 404);
        }

        $kategori->delete();

        return new KategoriResource(true, 'Data Kategori Berhasil Dihapus!', null);
    }
}
