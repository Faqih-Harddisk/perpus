<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    const DENDA_PER_HARI = 2000;

    protected $table = 'peminjamens';

    protected $fillable = [
        'siswa_id', 'buku_id', 'tgl_pinjam', 'tgl_kembali_rencana', 'tgl_kembali_aktual', 'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Jumlah hari terlambat
    public function getHariTerlambatAttribute()
    {
        $batas = Carbon::parse($this->tgl_kembali_rencana)->startOfDay();

        $acuan = $this->tgl_kembali_aktual
            ? Carbon::parse($this->tgl_kembali_aktual)->startOfDay()
            : Carbon::today();

        if ($acuan->lte($batas)) {
            return 0;
        }

        return (int) $batas->diffInDays($acuan);
    }

    // Total denda dalam rupiah
    public function getDendaAttribute()
    {
        return $this->hari_terlambat * self::DENDA_PER_HARI;
    }
}