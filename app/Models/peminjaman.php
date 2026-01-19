<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamen';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_peminjaman',
        'tanggal_jatuh_tempo',
        'tanggal_pengembalian',
        'durasi',
        'status',
        'hari_telat',
        'denda',
        'denda_lunas',
    ];

    protected $casts = [
        'tanggal_peminjaman'  => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_pengembalian'=> 'date',
        'denda_lunas'         => 'boolean',
    ];

    /* ================= RELATION ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(buku::class);
    }

    /* ================= HELPER LOGIC ================= */

    /**
     * Cek apakah peminjaman telat
     */
    public function isTerlambat(): bool
    {
        return now()->startOfDay()->gt(
            Carbon::parse($this->tanggal_jatuh_tempo)->startOfDay()
        );
    }

    /**
     * Hitung hari telat
     */
    public function getHariTelat(): int
    {
        if (!$this->isTerlambat()) {
            return 0;
        }

        return Carbon::parse($this->tanggal_jatuh_tempo)
            ->startOfDay()
            ->diffInDays(now()->startOfDay());
    }

    /**
     * Hitung total denda
     */
    public function hitungDenda(): int
    {
        return $this->getHariTelat() * 1000;
    }

    /**
     * Apakah boleh dikembalikan user
     */
    public function bolehDikembalikan(): bool
    {
        return $this->status === 'Dipinjam'
            && $this->denda === 0;
    }
}
