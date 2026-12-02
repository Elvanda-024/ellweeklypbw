
<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Elvanda Sri Utami",
        "nim" => "1324252620024",
        "prodi" => "Teknologi Informasi",
        "gambar" => "elv.jpeg",
    ]);
});

Route::get('/kontak', function () {
    return view('kontak', [
        "title" => "Contact",
    ]);
});

// Routing Berita
Route::get('/berita', [BeritaController::class, 'tampilberita']);

Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

// Routing Mahasiswa
Route::get('/tambahdata', [MahasiswaController::class, 'tambahmahasiswa'])
    ->name('tambahdata');

Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])
    ->name('datamahasiswa');

Route::post('/inserttambahmahasiswa', [MahasiswaController::class, 'inserttambahmahasiswa'])
    ->name('inserttambahmahasiswa');

Route::get('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])
    ->name('editmahasiswa');

Route::put('/updatemahasiswa/{id}', [MahasiswaController::class, 'updatemahasiswa'])
    ->name('updatemahasiswa');

Route::delete('/hapusmahasiswa/{id}', [MahasiswaController::class, 'hapusmahasiswa'])
    ->name('hapusmahasiswa');
