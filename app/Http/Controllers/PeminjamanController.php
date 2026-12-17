<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // ===== SISI SISWA =====

    public function formPinjam(Request $request)
    {
        $keyword = $request->cari;

        $buku = Buku::where('stok', '>', 0)
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('judul', 'like', "%$keyword%")
                      ->orWhere('kode_buku', 'like', "%$keyword%")
                      ->orWhere('pengarang', 'like', "%$keyword%");
                });
            })
            ->orderByDesc('id')
            ->get();

        return view('siswa.pinjam', compact('buku', 'keyword'));
    }

    public function prosesPinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $buku = Buku::where('id', $request->buku_id)->lockForUpdate()->first();

                if ($buku->stok < 1) {
                    throw new \RuntimeException('Stok buku habis.');
                }

                Peminjaman::create([
                    'siswa_id' => session('siswa_id'),
                    'buku_id' => $buku->id,
                    'tgl_pinjam' => now()->toDateString(),
                    'tgl_kembali_rencana' => now()->addDays(7)->toDateString(),
                    'status' => 'Dipinjam',
                ]);

                $buku->decrement('stok');
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['buku_id' => $e->getMessage()]);
        }

        return redirect()->route('siswa.dashboard')->with('sukses', 'Buku berhasil dipinjam. Kembalikan sebelum 7 hari.');
    }

    public function formKembalikan()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('siswa_id', session('siswa_id'))
            ->where('status', 'Dipinjam')
            ->orderByDesc('id')
            ->get();

        return view('siswa.kembalikan', compact('peminjaman'));
    }

    public function prosesKembalikan(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->where('siswa_id', session('siswa_id'))
            ->where('status', 'Dipinjam')
            ->firstOrFail();

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => 'Dikembalikan',
                'tgl_kembali_aktual' => now()->toDateString(),
            ]);
            $peminjaman->buku->increment('stok');
        });

        return redirect()->route('siswa.dashboard')->with('sukses', 'Buku berhasil dikembalikan.');
    }

    public function riwayat()
    {
        $riwayat = Peminjaman::with('buku')
            ->where('siswa_id', session('siswa_id'))
            ->orderByDesc('id')
            ->get();

        return view('siswa.riwayat', compact('riwayat'));
    }

    public function batalkan($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->where('siswa_id', session('siswa_id'))
            ->where('status', 'Dipinjam')
            ->firstOrFail();

        if ($peminjaman->hari_terlambat > 0) {
            return redirect()->route('siswa.riwayat')
                ->with('error', 'Peminjaman yang sudah terlambat tidak bisa dibatalkan. Kembalikan buku dan selesaikan denda.');
        }

        DB::transaction(function () use ($peminjaman) {
            $buku = Buku::where('id', $peminjaman->buku_id)->lockForUpdate()->first();
            if ($buku) {
                $buku->increment('stok');
            }
            $peminjaman->delete();
        });

        return redirect()->route('siswa.riwayat')->with('sukses', 'Peminjaman berhasil dibatalkan dan stok buku dikembalikan.');
    }

    // ===== SISI ADMIN =====

    public function index(Request $request)
    {
        $keyword = $request->cari;
        $status = $request->status;

        $peminjaman = Peminjaman::with(['siswa', 'buku'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->whereHas('siswa', function ($q) use ($keyword) {
                        $q->where('nama_siswa', 'like', "%$keyword%")
                          ->orWhere('nis', 'like', "%$keyword%");
                    })->orWhereHas('buku', function ($q) use ($keyword) {
                        $q->where('judul', 'like', "%$keyword%");
                    });
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('id')
            ->get();

        return view('admin.transaksi.index', compact('peminjaman', 'keyword', 'status'));
    }

    public function tandaiKembali($id)
    {
        $peminjaman = Peminjaman::where('id', $id)->where('status', 'Dipinjam')->firstOrFail();

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => 'Dikembalikan',
                'tgl_kembali_aktual' => now()->toDateString(),
            ]);
            $peminjaman->buku->increment('stok');
        });

        return redirect()->route('transaksi.index')->with('sukses', 'Buku ditandai sudah kembali.');
    }
}