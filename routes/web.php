<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\buku;
use App\Models\peminjaman;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\bukuController;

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
Route::get('/detail/{buku}', 'bukuController@detail')->name('detail');


Route::get('/login', 'UserController@login')->name('login');
Route::post('/postlogin', 'UserController@postlogin')->name('postlogin');
Route::get('/register', 'UserController@register')->name('register');
Route::post('/postreg', 'UserController@postreg')->name('postreg');

Route::middleware('auth')->group(function () {
    Route::get('/logout', 'UserController@logout')->name('logout');

    Route::get('/buku', 'bukuController@buku')->name('buku');
    Route::post('/pinjam/{buku}', 'bukuController@pinjam')->name('pinjam');
    Route::get('/riwayat', 'bukuController@riwayat')->name('riwayat');


    Route::get('/kembalikan/{id}', [bukuController::class, 'kembalikanBuku'])->name('kembalikan');


    Route::get('/dashboard', 'AdminController@dashboard')->name('admin.dashboard');

    Route::get('/riwayatPeminjaman', 'AdminController@riwayatPeminjaman')->name('admin.riwayatPeminjaman');
    
    
    //MANAJEMEN BUKU
    Route::get('/manajemenBuku', 'AdminController@manajemenBuku')->name('admin.manajemenBuku');

    Route::post('/tambahBuku', 'AdminController@tambahBuku')->name('tambahBuku');
    Route::post('/updateBuku/{buku}', 'AdminController@updateBuku')->name('updateBuku');
    Route::delete('/deleteBuku/{buku}', [AdminController::class, 'deleteBuku'])->name('deleteBuku');

    //KONFIRMASI PEMINJAMAN
    Route::get('/admin/peminjaman', [AdminController::class, 'peminjaman'])->name('admin.peminjaman');
    Route::post('/admin/peminjaman/{id}/kembalikan', [AdminController::class, 'konfirmasiPengembalian'])->name('admin.konfirmasi');


});
