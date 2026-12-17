@extends('layouts.siswa')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')
  <div class="card">
    <h3 style="margin-bottom:10px;">Riwayat Peminjaman Saya</h3>

    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table>
      <tr>
        <th>No</th>
        <th>Buku</th>
        <th>Tgl Pinjam</th>
        <th>Batas Kembali</th>
        <th>Tgl Kembali Aktual</th>
        <th>Status</th>
        <th>Terlambat</th>
        <th>Denda</th>
        <th>Aksi</th>
      </tr>
      @forelse ($riwayat as $r)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $r->buku->judul ?? '-' }}</td>
        <td>{{ $r->tgl_pinjam }}</td>
        <td>{{ $r->tgl_kembali_rencana }}</td>
        <td>{{ $r->tgl_kembali_aktual ?? '-' }}</td>
        <td>
          @if ($r->status == 'Dipinjam')
            <span class="badge badge-pinjam">Dipinjam</span>
          @else
            <span class="badge badge-kembali">Dikembalikan</span>
          @endif
        </td>
        <td>{{ $r->hari_terlambat > 0 ? $r->hari_terlambat . ' hari' : '-' }}</td>
        <td>{{ $r->denda > 0 ? 'Rp ' . number_format($r->denda, 0, ',', '.') : '-' }}</td>
        <td>
          @if ($r->status == 'Dipinjam' && $r->hari_terlambat == 0)
            <form action="{{ route('siswa.batal', $r->id) }}" method="POST" style="display:inline;"
                  onsubmit="return confirm('Batalkan peminjaman buku ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-small">Batalkan</button>
            </form>
          @elseif ($r->status == 'Dipinjam')
            <span style="font-size:12px; color:#6b6f76;">Terlambat, tidak bisa dibatalkan</span>
          @else
            -
          @endif
        </td>
      </tr>
      @empty
      <tr><td colspan="9" style="text-align:center;">Belum ada riwayat peminjaman.</td></tr>
      @endforelse
    </table>
  </div>
@endsection