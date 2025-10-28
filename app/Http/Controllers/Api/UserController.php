<?php

namespace App\Http\Controllers\Api;

//import Model "User"
use App\Models\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

//import Resource "UserResource"
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get all users
        $users = User::latest()->paginate(5);

        //return collection of users as a resource
        return new UserResource(true, 'List Data Users', $users);

    }

    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
           
            'name'     => 'required',
            'email'   => 'required',
            'password'   => 'required',
            'role'   => 'required',
        ]);

       


        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);

             $password = Hash::make($request->password);
        }


        //create user
        $user = User::create([
           
            'name'     => $request->name,
            'email'   => $request->email,
            'password'   => $request->password,
            'role'   => $request->role,
        ]);

        //return response
        return new UserResource(true, 'Data User Berhasil Ditambahkan!', $user);
    }

     /**
     * show
     *
     * @param  mixed $user
     * @return void
     */
    public function show($id)
    {
        //find user by ID
        $user = User::find($id);

        //return single user as a resource
        return new UserResource(true, 'Detail Data User!', $user);

        
    }

     /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $user
     * @return void
     */
    public function update(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
              
            'name'     => 'required',
            'email'   => 'required',
            'password'   => 'required',
            'role'   => 'required',
        ]);

       
        //find userUser by ID
        $user = User::find($id);



            //update user without image
            $user->update([
            'name'     => $request->name,
            'email'   => $request->email,
            'password'   => $request->password,
            'role'   => $request->role,
            ]);
        

        //return response
        return new UserResource(true, 'Data User Berhasil Diubah!', $user);
    }

 /**
     * Hapus data user berdasarkan ID
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Data User Tidak Ditemukan',
            ], 404);
        }

        $user->delete();

        return new UserResource(true, 'Data User Berhasil Dihapus!', null);
    }
}
