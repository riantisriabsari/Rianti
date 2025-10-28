<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

     protected $fillable = [
        'siswa_id',
        'buku_id',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        
    ];

      public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

     public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    } 
}
