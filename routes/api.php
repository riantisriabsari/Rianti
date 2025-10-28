<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
//users
Route::apiResource('/users', App\Http\Controllers\Api\UserController::class);
//siswas
Route::apiResource('/siswas', App\Http\Controllers\Api\SiswaController::class);
//kategoris
Route::apiResource('/kategoris', App\Http\Controllers\Api\KategoriController::class);
//bukus
Route::apiResource('/bukus', App\Http\Controllers\Api\BukuController::class);
//peminjamens
Route::apiResource('/peminjamans', App\Http\Controllers\Api\PeminjamanController::class);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

});

