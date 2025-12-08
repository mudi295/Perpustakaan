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
    public function dashboard(User $user, buku $buku, peminjaman $peminjaman) {
        // Hitung jumlah buku
    $jumlahBuku = buku::count();

    // Hitung peminjaman aktif (status: dipinjam)
    $peminjamanAktif = peminjaman::where('status', 'dipinjam')->count();

    // Hitung jumlah user
    $jumlahUser = user::count();

    // Hitung jumlah buku yang stoknya habis
    $stokHabis = buku::where('stok', 0)->count();

    return view('admin.dashboard', [
        'jumlahBuku' => $jumlahBuku,
        'peminjamanAktif' => $peminjamanAktif,
        'jumlahUser' => $jumlahUser,
        'stokHabis' => $stokHabis,
    ]);
    }

    //MANAJEMEN BUKU
    public function manajemenBuku(buku $buku) {
        $kategori = kategori::all();
        $bukus = buku::all();
        return view('admin.manajemenBuku',compact('kategori','bukus'));
    }

    // Fungsi untuk menambah buku
    public function tambahBuku(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|digits:4', // Validasi tahun terbit 4 digit
            'penerbit' => 'required|string|max:255',
            'keterangan' => 'required|string|max:255',
            'stok' => 'required|integer|min:1', // Stok harus lebih dari 0
            'kategori' => 'required|exists:kategoris,id', // Pastikan kategori ada di tabel kategoris
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048' // Validasi foto
        ]);

        // Menyimpan data buku ke database
        $buku = new Buku();
        $buku->judul = $validated['judul'];
        $buku->penulis = $validated['penulis'];
        $buku->tahun_terbit = $validated['tahun_terbit'];
        $buku->penerbit = $validated['penerbit'];
        $buku->keterangan = $validated['keterangan'];
        $buku->stok = $validated['stok'];
        $buku->kategori_id = $validated['kategori'];

        // Cek apakah ada file foto
        if ($request->hasFile('foto')) {
            // Simpan foto ke storage/public
            $fotoPath = $request->file('foto')->store('public/buku');
            // Simpan path foto ke database
            $buku->foto = str_replace('public', 'storage', $fotoPath);
        }

        // Simpan buku ke database
        $buku->save();

        // Redirect ke halaman manajemen buku dengan pesan sukses
        return redirect()->route('admin.manajemenBuku')->with('status', 'Buku ' . $buku->judul . ' berhasil ditambahkan!');
    }



    public function updateBuku(Request $request, Buku $buku)
{
    // Validasi data input
    $validatedData = $request->validate([
        'judul' => 'required|string|max:255',
        'penulis' => 'required|string|max:255',
        'tahun_terbit' => 'required|integer',
        'penerbit' => 'required|string|max:255',
        'stok' => 'required|integer',
        'kategori' => 'required|exists:kategoris,id', // pastikan kategori ada
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // validasi foto (optional)
    ]);

    // Update data buku
    $buku->judul = $validatedData['judul'];
    $buku->penulis = $validatedData['penulis'];
    $buku->tahun_terbit = $validatedData['tahun_terbit'];
    $buku->penerbit = $validatedData['penerbit'];
    $buku->stok = $validatedData['stok'];
    $buku->kategori_id = $validatedData['kategori'];

    // Cek apakah ada foto baru yang diupload
    if ($request->hasFile('foto')) {
        // Hapus foto lama jika ada
        if ($buku->foto && file_exists(public_path($buku->foto))) {
            unlink(public_path($buku->foto));
        }

        // Simpan foto baru
        $fotoPath = $request->file('foto')->store('images/buku', 'public');
        $buku->foto = $fotoPath;
    }

    // Simpan perubahan
    $buku->save();

    return redirect()->route('admin.manajemenBuku')->with([
    'status' => 'Buku '. $buku->judul . ' berhasil diperbarui!',
]);

}

public function deleteBuku(buku $buku)
    {
        // Cari buku berdasarkan ID
        $buku = Buku::findOrFail($buku->id);

        // Hapus foto jika ada
        if ($buku->foto) {
            // Hapus file foto dari penyimpanan
            $fotoPath = public_path('storage/' . $buku->foto);
            if (file_exists($fotoPath)) {
                unlink($fotoPath); // Hapus file foto
            }
        }

        // Hapus buku dari database
        $buku->delete();

        // Redirect dengan status berhasil
        return redirect()->route('admin.manajemenBuku')->with('status', 'Buku ' . $buku->judul . ' berhasil dihapus!');
    }



    public function peminjaman()
    {
        // Ambil semua peminjaman relevan untuk admin view
        // biar tabel utama bisa menampilkan status apa pun
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.peminjaman', compact('peminjaman'));
    }

    public function konfirmasiPengembalian($id)
    {
        // Cari peminjaman
        $peminjaman = peminjaman::with('buku')->findOrFail($id);

        // Hanya proses kalau status-nya Menunggu_Konfirmasi
        if ($peminjaman->status !== 'Menunggu_Konfirmasi') {
            return redirect()->route('admin.peminjaman')
                ->with('status', 'Peminjaman ini tidak dalam status menunggu konfirmasi.');
        }

        // Set status & tanggal pengembalian
        $peminjaman->status = 'Dikembalikan';
        $peminjaman->tanggal_pengembalian = now();
        $peminjaman->save();

        // Kembalikan stok buku
        $buku = $peminjaman->buku;
        if ($buku) {
            $buku->stok += 1;
            $buku->save();
        }

        return redirect()->route('admin.peminjaman')->with('status', 'Buku berhasil dikonfirmasi pengembaliannya!');
    }

    public function riwayatPeminjaman()
    {
        // Peminjaman yang masih dipinjam
        $peminjamanDipinjam = Peminjaman::where('status', 'Dipinjam')
            ->with('user', 'buku')
            ->get();

        // Peminjaman yang sudah dikembalikan
        $peminjamanDikembalikan = Peminjaman::where('status', 'Dikembalikan')
            ->with('user', 'buku')
            ->get();

        return view('admin.riwayatPeminjaman', compact('peminjamanDipinjam', 'peminjamanDikembalikan'));
    }
}
