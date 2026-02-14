<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'siswa_id',
        'buku_id',
        'tanggal_pinjam',
        'status'
    ];

   public function siswa()
{
    return $this->belongsTo(Siswa::class);
}


    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}



