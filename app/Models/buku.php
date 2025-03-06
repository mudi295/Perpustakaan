<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $dates = ['tanggal_peminjaman','tanggal_pengembalian'];
    protected $fillable = ['kategori_id','judul','penulis','penerbit','tahun_terbit','keterangan','foto'];

    public function peminjaman(){
        return $this->hasMany(peminjaman::class);
    }

    public function riwayat(){
        return $this->hasMany(riwayat::class);
    }

    public function kategori(){
        return $this->belongsTo(kategori::class);
    }
}
