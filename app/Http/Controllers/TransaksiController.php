<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;

class TransaksiController extends Controller
{
    public function create()
    {
        $siswa = Siswa::orderBy('id')->get();
        $buku = Buku::where('stok', '>', 0)->orderBy('id')->get();

        return view('admin.transaksi.tambah', compact('siswa', 'buku'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tgl_pinjam' => 'required|date|date_equals:today',
            'tgl_kembali_rencana' => 'required|date|after_or_equal:tgl_pinjam',
        ], [
            'tgl_pinjam.date_equals' => 'Tanggal pinjam harus tanggal hari ini.',
            'tgl_kembali_rencana.after_or_equal' => 'Batas kembali tidak boleh lebih awal dari tanggal pinjam.',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $buku = Buku::where('id', $data['buku_id'])->lockForUpdate()->first();

                if ($buku->stok < 1) {
                    throw new \RuntimeException('Stok buku habis.');
                }

                Peminjaman::create([
                    'siswa_id' => $data['siswa_id'],
                    'buku_id' => $data['buku_id'],
                    'tgl_pinjam' => $data['tgl_pinjam'],
                    'tgl_kembali_rencana' => $data['tgl_kembali_rencana'],
                    'status' => 'Dipinjam',
                ]);

                $buku->decrement('stok');
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['buku_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('transaksi.index')->with('sukses', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::with(['siswa', 'buku'])->findOrFail($id);

        return view('admin.transaksi.edit', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $data = $request->validate([
            'tgl_kembali_rencana' => 'required|date|after_or_equal:' . $peminjaman->tgl_pinjam,
            'status' => 'required|in:Dipinjam,Dikembalikan',
        ], [
            'tgl_kembali_rencana.after_or_equal' => 'Batas kembali tidak boleh lebih awal dari tanggal pinjam.',
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $data) {
                $buku = Buku::where('id', $peminjaman->buku_id)->lockForUpdate()->first();

                if ($peminjaman->status === 'Dipinjam' && $data['status'] === 'Dikembalikan') {
                    $buku->increment('stok');
                    $peminjaman->tgl_kembali_aktual = now()->toDateString();
                } elseif ($peminjaman->status === 'Dikembalikan' && $data['status'] === 'Dipinjam') {
                    if ($buku->stok < 1) {
                        throw new \RuntimeException('Stok buku habis, tidak bisa diubah kembali ke Dipinjam.');
                    }
                    $buku->decrement('stok');
                    $peminjaman->tgl_kembali_aktual = null;
                }

                $peminjaman->tgl_kembali_rencana = $data['tgl_kembali_rencana'];
                $peminjaman->status = $data['status'];
                $peminjaman->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()])->withInput();
        }

        return redirect()->route('transaksi.index')->with('sukses', 'Transaksi berhasil diupdate.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'Dipinjam') {
                $peminjaman->buku->increment('stok');
            }
            $peminjaman->delete();
        });

        return redirect()->route('transaksi.index')->with('sukses', 'Transaksi berhasil dihapus.');
    }

    private function getFilteredTransaksi(Request $request)
    {
        $keyword = $request->cari;
        $status = $request->status;

        return Peminjaman::with(['siswa', 'buku'])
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
    }

    public function exportExcel(Request $request)
    {
        $peminjaman = $this->getFilteredTransaksi($request);
        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.xls';

        return response()
            ->view('admin.transaksi.report-excel', compact('peminjaman'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function exportPdf(Request $request)
    {
        $peminjaman = $this->getFilteredTransaksi($request);
        $status = $request->status;
        $keyword = $request->cari;

        return view('admin.transaksi.report-pdf', compact('peminjaman', 'status', 'keyword'));
    }
}