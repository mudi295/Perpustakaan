<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\peminjaman;
use App\Models\riwayat;
use App\Models\kategori;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class bukuController extends Controller
{
    public function home(Request $request)
    {
        $kategori = \App\Models\kategori::all();

        $query = buku::query()->with('kategori');

        // search judul / penulis
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%");
            });
        }

        // filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        return view('home', compact('data', 'kategori'));
    }

    public function daftarBuku(Request $request)
    {
        $kategori = \App\Models\kategori::all();

        $query = buku::query()->with('kategori');

        // search judul / penulis
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%");
            });
        }

        // filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        return view('daftarBuku', compact('data', 'kategori'));
    }

    public function detail(Request $request, buku $buku)
    {
        return view('detail', compact('buku'));
    }

    public function buku()
{
    $peminjaman = peminjaman::where('user_id', auth()->id())
        ->whereIn('status', ['Dipinjam', 'Menunggu_Pembayaran', 'Menunggu_Konfirmasi'])
        ->with('buku')
        ->get();

    foreach ($peminjaman as $item) {
        $hariIni    = Carbon::today();
        $jatuhTempo = Carbon::parse($item->tanggal_jatuh_tempo);

        if ($hariIni->gt($jatuhTempo)) {
            $hariTelat = $jatuhTempo->diffInDays($hariIni);
            $item->hari_telat = $hariTelat;
            $item->denda = $hariTelat * 1000;

            // 🔥 KUNCI PERBAIKAN
            if ($item->status === 'Dipinjam') {
                $item->update([
                    'status' => 'Menunggu_Pembayaran'
                ]);
            }
        } else {
            $item->hari_telat = 0;
            $item->denda = 0;
        }
    }

    return view('buku', compact('peminjaman'));
}






    public function pinjam(Request $request, buku $buku)
    {
        $request->validate([
            'durasi' => 'required|integer|min:1',
        ]);

        // Cek stok
        if ($buku->stok < 1) {
            return redirect()->back()->with('status', 'Stok buku habis!');
        }

        $tanggalPinjam  = Carbon::now();
        $tanggalJatuh   = Carbon::now()->addDays($request->durasi);

        peminjaman::create([
            'user_id'             => Auth::id(),
            'buku_id'             => $buku->id,
            'tanggal_peminjaman'  => $tanggalPinjam,
            'tanggal_jatuh_tempo' => $tanggalJatuh,
            'durasi'              => $request->durasi,
            'status'              => 'Dipinjam',
        ]);

        // Kurangi stok buku
        $buku->decrement('stok');

        return redirect()->route('buku')->with('status', 'Berhasil Dipinjam!');
    }

    public function kembalikanBuku($id)
{
    $peminjaman = peminjaman::with('buku')->findOrFail($id);

    if ($peminjaman->user_id !== Auth::id()) {
        return back()->with('status', 'Akses tidak diizinkan.');
    }

    // ❌ BLOK KALAU BELUM BAYAR DENDA
    if ($peminjaman->status === 'Menunggu_Pembayaran') {
        return back()->with(
            'status',
            'Silakan lunasi denda terlebih dahulu ke admin.'
        );
    }

    if ($peminjaman->status === 'Dipinjam') {
        $peminjaman->update([
            'status' => 'Menunggu_Konfirmasi',
            'tanggal_pengembalian' => now()
        ]);

        return back()->with(
            'status',
            'Pengembalian diajukan, menunggu konfirmasi admin.'
        );
    }

    return back()->with('status', 'Status tidak valid.');
}



    public function riwayat()
    {
        $peminjaman = peminjaman::where('user_id', auth()->id())
            ->where('status', 'Dikembalikan')
            ->with('buku')
            ->get();

        return view('riwayat', compact('peminjaman'));
    }
}
