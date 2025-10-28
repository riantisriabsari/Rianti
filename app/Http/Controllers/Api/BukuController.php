<?php

namespace App\Http\Controllers\Api;

//import Model "Buku"
use App\Models\Buku;
use App\Models\Kategori;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

//import Resource "BukuResource"
use App\Http\Resources\BukuResource;

//import Facade "Storage"
use Illuminate\Support\Facades\Storage;

//import Facade "Validator"
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all bukus
        $bukus = Buku::with('kategori')->latest()->paginate(5);

        //return collection of bukus as a resource
        return new BukuResource(true, 'List Data Bukus', $bukus);
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'kode_buku'     => 'required',
            'judul'  => 'required',
            'pengarang'   => 'required',
            'isbn'  => 'required',
            'penerbit'   => 'required',
             'stok'   => 'required',
            'kategori_id'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //upload image
        $image = $request->file('image');
        $image->storeAs('public/bukus', $image->hashName());

        //create buku
        $buku = Buku::create([
            'image'     => $image->hashName(),
            'kode_buku'     => $request->kode_buku,
            'judul'   => $request->judul,
            'pengarang'   => $request->pengarang,
            'isbn'   => $request->isbn,
            'penerbit'   => $request->penerbit,
            'stok'   => $request->stok,
            'kategori_id'   => $request->kategori_id,
        ]);

        //return response
        return new BukuResource(true, 'Data Buku Berhasil Ditambahkan!', $buku);
    }

    /**
     * show
     *
     * @param  mixed $buku
     * @return void
     */
    public function show($id)
    {
        //find buku by ID
        $buku = Buku::with('kategori')->find($id);

        //return single buku as a resource
        return new BukuResource(true, 'Detail Data Buku!', $buku);
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $buku
     * @return void
     */
    public function update(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
              'kode_buku'     => 'required',
            'judul'  => 'required',
            'pengarang'   => 'required',
            'isbn'  => 'required',
            'penerbit'   => 'required',
             'stok'   => 'required',
            'kategori_id'   => 'required',
            
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find buku by ID
        $buku = Buku::find($id);

        //check if image is not empty
        if ($request->hasFile('image')) {

            //upload image
            $image = $request->file('image');
            $image->storeAs('public/bukus', $image->hashName());

            //delete old image
            Storage::delete('public/bukus/'.basename($buku->image));

            //update bukuwith new image
            $buku->update([
            'image'     => $image->hashName(),
            'kode_buku'     => $request->kode_buku,
            'judul'   => $request->judul,
            'pengarang'   => $request->pengarang,
            'isbn'   => $request->isbn,
            'penerbit'   => $request->penerbit,
            'stok'   => $request->stok,
            'kategori_id'   => $request->kategori_id,
            ]);

        } else {

            //update buku without image
            $buku->update([
            'kode_buku'     => $request->kode_buku,
            'judul'   => $request->judul,
            'pengarang'   => $request->pengarang,
            'isbn'   => $request->isbn,
            'penerbit'   => $request->penerbit,
            'stok'   => $request->stok,
            'kategori_id'   => $request->kategori_id,
            ]);
        }

        //return response
        return new BukuResource(true, 'DataBuku Berhasil Diubah!', $buku);
    }

    /**
     * destroy
     *
     * @param  mixed $buku
     * @return void
     */
     public function destroy($id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data Buku Tidak Ditemukan',
            ], 404);
        }

        $buku->delete();

        return new BukuResource(true, 'Data Buku Berhasil Dihapus!', null);
    }
}