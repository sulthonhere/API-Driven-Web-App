<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiApiController;

Route::get('/pegawai', [PegawaiApiController::class, 'index']);
Route::get('/pegawai/search/{name}', [PegawaiApiController::class, 'search']);

Route::post('/pegawai', [PegawaiApiController::class, 'store']);
Route::put('/pegawai/{id_peg}', [PegawaiApiController::class, 'update']);
Route::delete('/pegawai/{id_peg}', [PegawaiApiController::class, 'destroy']);
