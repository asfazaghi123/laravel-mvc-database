<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', [PageController::class, 'halo']);

Route::get('/profil', [PageController::class, 'profil']);

Route::get('/mahasiswa', [PageController::class, 'mahasiswa']);

Route::get('/form', [PageController::class, 'form']);

Route::post('/tambah', [PageController::class, 'tambah']);

Route::get('/edit/{id}', [PageController::class, 'edit']);

Route::post('/update/{id}', [PageController::class, 'update']);

Route::get('/hapus/{id}', [PageController::class, 'hapus']);