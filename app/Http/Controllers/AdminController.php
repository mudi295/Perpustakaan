<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\User;
use App\Models\peminjaman;
use App\Models\kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /* ================= 1. DASHBOARD & STATISTIK ================= */

    public function dashboard()
    {
        $data = [
            'jumlahBuku'      => Buku::count(),
            'peminjamanAktif' => Peminjaman::whereIn('status', ['Dipinjam', 'Menunggu_Pembayaran', 'Menunggu_Konfirmasi'])->count(),
            'jumlahUser'      => User::count(),
            'stokHabis'       => Buku::where('stok', 0)->count(),
        ];

        return view('admin.dashboard', $data);
    }

    public function statistik()
    {
        // Statistik Ringkas
        $totalAktif    = Peminjaman::whereIn('status', ['Dipinjam', 'Menunggu_Pembayaran', 'Menunggu_Konfirmasi'])->count();
        $totalRiwayat  = Peminjaman::count();
        $totalDenda    = Peminjaman::where('denda_lunas', true)->sum('denda');

        // Buku Terpopuler (Top 5)
        $topBooks = Peminjaman::select('buku_id', DB::raw('count(*) as total'))
            ->with('buku')
            ->groupBy('buku_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'judul' => $item->buku->judul ?? 'Buku Dihapus',
                'total' => $item->total
            ]);

        $bukuTerpopuler = $topBooks->first()['judul'] ?? '-';

        // Data List
        $riwayat = Peminjaman::with(['user', 'buku'])->latest()->limit(10)->get();
        $denda   = Peminjaman::with(['user', 'buku'])->where('denda', '>', 0)->where('denda_lunas', true)->latest()->limit(10)->get();

        return view('admin.statistik', compact(
            'totalAktif', 'totalRiwayat', 'totalDenda', 
            'topBooks', 'bukuTerpopuler', 'riwayat', 'denda'
        ));
    }

    /* ================= 2. MANAJEMEN USER ================= */

    public function manajemenUser()
    {
        $users = User::orderBy('role')->orderBy('nama')->get();
        return view('admin.manajemenUser', compact('users'));
    }

    public function tambahUser(Request $request)
    {
        $data = $request->validate([
            'NIM'      => 'required|numeric|unique:users,NIM',
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,pengunjung',
        ]);

        $data['password'] = Hash::make($request->password);
        User::create($data);

        return back()->with('success', '👤 User berhasil ditambahkan');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'NIM'      => 'required|numeric|unique:users,NIM,' . $user->id,
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,' . $user->id,
            'role'     => 'required|in:admin,pengunjung',
        ]);

        $user->update($data);
        return back()->with('success', '✏️ Data user berhasil diperbarui');
    }

    public function deleteUser(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', '❌ Tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return back()->with('success', '🗑️ User berhasil dihapus');
    }

    /* ================= 3. MANAJEMEN BUKU ================= */

    public function manajemenBuku()
    {
        $bukus = Buku::with('kategori')->get();
        $kategori = Kategori::all();
        return view('admin.manajemenBuku', compact('bukus', 'kategori'));
    }

    public function tambahBuku(Request $request)
    {
        $data = $request->validate([
            'judul'        => 'required|string',
            'penulis'      => 'required|string',
            'penerbit'     => 'required|string',
            'tahun_terbit' => 'required|digits:4',
            'stok'         => 'required|integer|min:0',
            'keterangan'   => 'required',
            'kategori'     => 'required|exists:kategoris,id',
            'foto'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('images', 'public');
        }

        $data['kategori_id'] = $request->kategori;
        Buku::create($data);

        return back()->with('success', '📚 Buku berhasil ditambahkan');
    }

    public function updateBuku(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul'        => 'required|string',
            'penulis'      => 'required|string',
            'penerbit'     => 'required|string',
            'tahun_terbit' => 'required|digits:4',
            'stok'         => 'required|integer|min:0',
            'keterangan'   => 'required',
            'kategori'     => 'required|exists:kategoris,id',
            'foto'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($buku->foto) Storage::disk('public')->delete($buku->foto);
            $data['foto'] = $request->file('foto')->store('images', 'public');
        }

        $data['kategori_id'] = $request->kategori;
        $buku->update($data);

        return back()->with('success', '✏️ Buku berhasil diperbarui');
    }

    public function deleteBuku(Buku $buku)
    {
        if ($buku->foto) Storage::disk('public')->delete($buku->foto);
        $buku->delete();
        return back()->with('success', '🗑️ Buku berhasil dihapus');
    }

    /* ================= 4. PROSES PEMINJAMAN & PENGEMBALIAN ================= */

    public function peminjaman()
    {
        // Mengambil peminjaman yang perlu tindakan admin (Konfirmasi Bayar / Konfirmasi Balik)
        $peminjaman = peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['Menunggu_Pembayaran', 'Menunggu_Konfirmasi'])
            ->latest()
            ->get();

        return view('admin.peminjaman', compact('peminjaman'));
    }

    public function konfirmasiPembayaran($id)
    {
        $peminjaman = peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu_Pembayaran') {
            return back()->with('error', 'Status tidak valid untuk konfirmasi pembayaran.');
        }

        $peminjaman->update([
            'denda_lunas' => true,
            'status'      => 'Menunggu_Konfirmasi'
        ]);

        return back()->with('success', '✅ Pembayaran denda berhasil dikonfirmasi.');
    }

    public function konfirmasiPengembalian($id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = peminjaman::with('buku')->findOrFail($id);

            // Validasi status & denda
            if ($peminjaman->status !== 'Menunggu_Konfirmasi') {
                return back()->with('error', 'Pengembalian belum diajukan oleh pengguna.');
            }

            if ($peminjaman->denda > 0 && !$peminjaman->denda_lunas) {
                return back()->with('error', 'Denda belum lunas, konfirmasi pembayaran dulu!');
            }

            // Update status peminjaman
            $peminjaman->update([
                'status' => 'Dikembalikan',
                'tanggal_pengembalian' => now()
            ]);

            // Kembalikan stok buku
            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }

            DB::commit();
            return redirect()->route('admin.peminjaman')->with('success', '📦 Pengembalian buku sukses dikonfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function riwayatpeminjaman()
    {
        $peminjamanDipinjam = Peminjaman::with(['user', 'buku'])->where('status', 'Dipinjam')->get();
        $peminjamanDikembalikan = Peminjaman::with(['user', 'buku'])->where('status', 'Dikembalikan')->get();

        return view('admin.riwayatpeminjaman', compact('peminjamanDipinjam', 'peminjamanDikembalikan'));
    }
}