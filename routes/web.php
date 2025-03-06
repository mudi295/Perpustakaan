<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\buku;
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

    Route::get('/kembalikan/{peminjaman}', 'bukuController@kembalikan')->name('kembalikan');
    Route::post('/kembali/{peminjaman}', 'bukuController@kembali')->name('kembali');


    Route::get('/pengguna', 'AdminController@pengguna')->name('admin.pengguna');

    Route::get('/vtambahuser', 'AdminController@vtambahuser')->name('vtambahuser');
    Route::post('/tambahuser', 'AdminController@tambahuser')->name('tambahuser');

    Route::get('/vedituser/{user}', 'AdminController@vedituser')->name('vedituser');
    Route::post('/edituser/{user}', 'AdminController@edituser')->name('edituser');

    Route::get('/hapususer/{user}', function(user $user) {
        $user->delete();
        return back()->with('status','Berhasil hapus : ' .$user->nama);
    })->name('hapususer');
    
    Route::get('/index', 'AdminController@index')->name('admin.index');

    Route::get('/vtambahbuku', 'AdminController@vtambahbuku')->name('vtambahbuku');
    Route::post('/tambahbuku', 'AdminController@tambahbuku')->name('tambahbuku');

    Route::get('/veditbuku/{buku}', 'AdminController@veditbuku')->name('veditbuku');
    Route::post('/editbuku/{buku}', 'AdminController@editbuku')->name('editbuku');
    
    Route::get('/hapusbuku/{buku}', function(buku $buku) {
        $buku->delete();
        return back()->with('status','Berhasil hapus : ' .$buku->judul);
    })->name('hapusbuku');


    Route::get('/riwayatBuku', 'AdminController@riwayatBuku')->name('admin.riwayatBuku');
});
