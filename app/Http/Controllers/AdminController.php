<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\User;
use App\Models\peminjaman;
use App\Models\kategori;
use App\Models\riwayat;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(buku $buku){
        $data = buku::all();
        return view('admin.index', compact('data'));
    }

    public function pengguna(User $user){
        $data = User::all();
        return view('admin.pengguna', compact('data'));
    }

    public function vtambahuser(){
        return view('admin.tambahUser');
    }

    public function tambahuser(Request $request,User $user){
        $request->validate([
            'nama'=>'required',
            'username'=>'required',
            'password'=>'required',
            'kontak'=>'required'
        ]);
        

       $user = User::create([
            'nama'=>$request->nama,
            'username'=>$request->username,
            'password'=>bcrypt($request->password),
            'kontak'=>$request->kontak,
            'role'=>'mahasiswa'
        ]);


        return redirect()->route('admin.pengguna',compact('user'))->with('status','Berhasil menambahkan: '.$user->nama);
    }

    public function vedituser(User $user){
        return view('admin.editUser',compact('user'));
    }

    public function edituser(Request $request, User $user){
        $data = $request->validate([
            'nama'=>'required',
            'username'=>'required',
            'password'=>'required',
            'kontak'=>'required'
        ]);

        $user->update($data);
        return redirect()->route('admin.pengguna')->with('status','Berhasil edit: '.$user->nama);
    }

    public function vtambahbuku(kategori $kategori){
        $kategori = kategori::all();
        return view('admin.tambahBuku',compact('kategori'));
    }

    public function tambahbuku(Request $request, buku $buku){
        $request->validate([
            'kategori_id'=>'required',
            'judul'=>'required',
            'penulis'=>'required',
            'penerbit'=>'required',
            'tahun_terbit'=>'required|numeric',
            'keterangan'=>'required',
            'foto'=>'required|file|image'
        ]);

        buku::create([
            'kategori_id'=>$request->kategori_id,
            'judul'=>$request->judul,
            'penulis'=>$request->penulis,
            'penerbit'=>$request->penerbit,
            'tahun_terbit'=>$request->tahun_terbit,
            'keterangan'=>$request->keterangan,
            'foto'=>$request->foto->store('images')
        ]);

        return redirect()->route('admin.index')->with('status','Berhasil tambah buku!');
    }

    public function veditbuku(buku $buku){
        $kategori = kategori::all();
        return view('admin.editbuku',compact('buku','kategori'));
    }

    public function editbuku(Request $request, buku $buku){
        $request->validate([
            'kategori_id'=>'required',
            'judul'=>'required',
            'penulis'=>'required',
            'penerbit'=>'required',
            'tahun_terbit'=>'required|numeric',
            'keterangan'=>'required',
            'foto'=>'nullable|sometimes|file|image'
        ]);

        if ($request->foto) {
            if (File::exists($buku->foto)) {
                unlink($buku->foto);
                $img = $request->foto->store('images');
            } else {
                $img = $request->foto->store('images');
            }
            
        } else {
            $img = $buku->foto;
        }

        $buku->kategori_id = $request->kategori_id;
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->penerbit = $request->penerbit;
        $buku->tahun_terbit = $request->tahun_terbit;
        $buku->keterangan = $request->keterangan;
        $buku->foto = $img;
        $buku->save();
        
        return redirect()->route('admin.index')->with('status','Berhasil edit: '.$buku->judul);
        
    }

    public function riwayatBuku(buku $buku, User $user, riwayat $riwayat, peminjaman $peminjaman){
        $data = peminjaman::where('status',['Dipinjam','Dikembalikan'])->with('riwayat')->get();
        return view('admin.riwayatBuku',compact('data'));
    }
}
