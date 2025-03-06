<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class riwayat extends Model
{
    use HasFactory;
    protected $guarded = ["id"];
    protected $fillable = ['user_id','buku_id','peminjaman_id','bukti'];

    public function buku(){
        return $this->belongsTo(buku::class, 'buku_id');
    }
    

    public function user(){
        return $this->belongsTo(user::class);
    }
}
