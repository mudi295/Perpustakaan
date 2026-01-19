<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\buku;
use App\Models\peminjaman;
use App\Models\kategori;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\bukuController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'bukuController@home')->name('home');
Route::get('/daftarBuku', 'bukuController@daftarBuku')->name('daftarBuku');
Route::get('/detail/{buku}', 'bukuController@detail')->name('detail');


Route::get('/login', 'UserController@login')->name('login');
Route::post('/postlogin', 'UserController@postlogin')->name('postlogin');
Route::get('/register', 'UserController@register')->name('register');
Route::post('/postreg', 'UserController@postreg')->name('postreg');

Route::middleware('auth')->group(function () {
    Route::post('/logout', 'UserController@logout')->name('logout');

    Route::post('/profile/update-name', [UserController::class, 'updateName'])
        ->name('profile.updateName');

    Route::post('/profile/update-password', [UserController::class, 'updatePassword'])
        ->name('profile.updatePassword');

    Route::get('/buku', [App\Http\Controllers\bukuController::class, 'buku'])->name('buku');
    Route::post('/pinjam/{buku}', 'bukuController@pinjam')->name('pinjam');
    Route::get('/riwayat', 'bukuController@riwayat')->name('riwayat');


    Route::get('/kembalikan/{id}', [bukuController::class, 'kembalikanBuku'])->name('kembalikan');


    Route::get('/dashboard', 'AdminController@dashboard')->name('admin.dashboard');
    Route::get('/statistik', 'AdminController@statistik')->name('admin.statistik');

    Route::get('/riwayatPeminjaman', 'AdminController@riwayatPeminjaman')->name('admin.riwayatPeminjaman');

    //MANAJEMEN USER
    Route::get('/manajemenUser', [AdminController::class, 'manajemenUser'])
    ->name('admin.manajemenUser');

    Route::post('/tambahUser', [AdminController::class,'tambahUser'])->name('admin.tambahUser');
Route::post('/updateUser/{user}', [AdminController::class,'updateUser'])->name('admin.updateUser');
Route::delete('/deleteUser/{user}', [AdminController::class,'deleteUser'])->name('admin.deleteUser');

    
    //MANAJEMEN BUKU
    Route::get('/manajemenBuku', 'AdminController@manajemenBuku')->name('admin.manajemenBuku');

    Route::post('/tambahBuku', 'AdminController@tambahBuku')->name('tambahBuku');
    Route::post('/updateBuku/{buku}', 'AdminController@updateBuku')->name('updateBuku');
    Route::delete('/deleteBuku/{buku}', [AdminController::class, 'deleteBuku'])->name('deleteBuku');

    //KONFIRMASI PEMINJAMAN
    Route::get('/admin/peminjaman', [AdminController::class, 'peminjaman'])->name('admin.peminjaman');
    // routes/web.php
Route::post('/admin/peminjaman/{id}/konfirmasi-pengembalian',
    [AdminController::class, 'konfirmasiPengembalian']
)->name('admin.konfirmasiPengembalian');
    Route::post('/admin/pembayaran/{id}', [AdminController::class, 'konfirmasiPembayaran'])
    ->name('admin.konfirmasiPembayaran');



});
