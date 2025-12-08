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

    public function detail(Request $request, buku $buku)
    {
        return view('detail', compact('buku'));
    }

    public function buku()
    {
        // peminjaman user login yang masih aktif / menunggu konfirmasi
        $peminjaman = peminjaman::where('user_id', auth()->id())
            ->whereIn('status', ['Dipinjam', 'Menunggu_Konfirmasi'])
            ->with('buku')
            ->get();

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
        // Cari peminjaman berdasarkan ID
        $peminjaman = peminjaman::with('buku')->findOrFail($id);

        // Pastikan milik user yang login
        if ($peminjaman->user_id !== Auth::id()) {
            return redirect()->back()->with('status', 'Akses tidak diizinkan.');
        }

        // Pastikan status masih Dipinjam
        if ($peminjaman->status == 'Dipinjam') {
            $peminjaman->status = 'Menunggu_Konfirmasi';
            $peminjaman->save();

            return redirect()->back()->with(
                'status',
                'Buku ' . $peminjaman->buku->judul . ' berhasil diajukan pengembalian, menunggu konfirmasi admin.'
            );
        }

        return redirect()->back()->with(
            'status',
            'Buku ' . $peminjaman->buku->judul . ' sudah dalam status ' . $peminjaman->status
        );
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
