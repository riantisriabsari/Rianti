<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Siswa extends Model

{
    use HasFactory;

    /**
     * Kolom yang boleh diisi (fillable)
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'nis',
        'kelas',
        'no_hp',
        'email',
        'tempat_lahir',
        'tgl_lahir',
        'alamat',
    ];
  public function peminjamas(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
   
}
