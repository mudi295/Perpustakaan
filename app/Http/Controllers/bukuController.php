<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\peminjaman;
use App\Models\riwayat;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class bukuController extends Controller
{
    public function home(){
        $data = buku::all();
        return view('home',compact('data'));
    }

    public function detail(Request $request, buku $buku){
        return view('detail',compact('buku'));
    }

    public function buku(){
        $peminjaman = peminjaman::where('user_id',auth()->id())->where('status','Dipinjam')->with('buku')->get();
        return view('buku',compact('peminjaman'));
    }

    public function pinjam(Request $request, buku $buku){
        $request->validate([
            'durasi' => 'required|integer|min:1'
        ]);

        $tanggalPinjam = Carbon::now();
        $tanggalKembali = Carbon::now()->addDays($request->durasi);

        peminjaman::create([
            'user_id'=>Auth::id(),
            'buku_id'=>$buku->id,
            'tanggal_peminjaman'=>$tanggalPinjam,
            'tanggal_pengembalian'=>$tanggalKembali,
            'durasi'=>$request->durasi,
            'status'=>'Dipinjam'
        ]);

        return redirect()->route('buku')->with('status','Berhasil Dipinjam!');
    }

    public function kembalikan(Request $request, peminjaman $peminjaman){
        $buku = $peminjaman->buku;
        return view('kembalikan',compact('buku','peminjaman'));
    }

    public function kembali(Request $request, peminjaman $peminjaman){
        $request->validate([
            'bukti'=>'required'
        ]);

        $riwayat = riwayat::create([
            'peminjaman_id'=>$peminjaman->id,
            'user_id'=>Auth::id(),
            'buku_id'=>$peminjaman->buku->id,
            'bukti'=>$request->bukti->store('images')
        ]);

        $peminjaman->update([
            'peminjaman_id'=>$peminjaman->id,
            'riwayat_id'=>$riwayat->id,
            'status'=>'Dikembalikan'
        ]);
        return redirect()->route('riwayat')->with('status','Berhasil Dikembalikan');
    }

    public function riwayat(){
        $peminjaman = peminjaman::where('user_id',auth()->id())->where('status','Dikembalikan')->with('buku')->get();
        return view('riwayat',compact('peminjaman'));
    }
}
