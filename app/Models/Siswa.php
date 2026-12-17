<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'nama_siswa', 'kelas', 'no_hp', 'alamat', 'username', 'password',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}