
<?php

use Illuminate\Support\Facades\Route;


// IMPORT CONTROLLER
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;


// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});


// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


// ROUTE YANG MEMERLUKAN LOGIN
Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');



    // DATA SISWA
    // Export PDF Siswa
    Route::get('/siswa/export-pdf', [SiswaController::class, 'exportPdf'])
        ->name('siswa.pdf');

    // CRUD Siswa
    Route::resource('siswa', SiswaController::class);

    // DATA OBAT
    // Export PDF Obat
    Route::get('/obat/export-pdf', [ObatController::class, 'exportPdf'])
        ->name('obat.pdf');

    // CRUD Obat
    Route::resource('obat', ObatController::class);


    // DATA KUNJUNGAN
    // Export PDF Kunjungan
    Route::get('/kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])
        ->name('kunjungan.pdf');

    // CRUD Kunjungan
    Route::resource('kunjungan', KunjunganController::class);

});


// ROUTE LOGIN, REGISTER, LOGOUT (BREEZE)
require __DIR__.'/auth.php';
