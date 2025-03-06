<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $dates = ['tanggal_peminjaman','tanggal_pengembalian'];
    protected $fillable = ['buku_id','user_id','tanggal_peminjaman','tanggal_pengembalian','durasi','status'];

    public function buku(){
        return $this->belongsTo(buku::class);
    }

    public function riwayat(){
        return $this->hasMany(riwayat::class);
    }

    public function user(){
        return $this->belongsTo(user::class);
    }
}
