@extends('layouts.siswa')

@section('title', 'Kembalikan Buku')
@section('page-title', 'Kembalikan Buku')

@section('content')

  <div class="card">
    <h3>Buku yang sedang kamu pinjam</h3>
    <table>
      <tr>
        <th>Judul</th>
        <th>Tgl Pinjam</th>
        <th>Batas Kembali</th>
        <th>Terlambat</th>
        <th>Denda</th>
        <th>Aksi</th>
      </tr>
      @forelse ($peminjaman as $p)
      <tr>
        <td>{{ $p->buku->judul }}</td>
        <td>{{ $p->tgl_pinjam }}</td>
        <td>{{ $p->tgl_kembali_rencana }}</td>
        <td>
          @if ($p->hari_terlambat > 0)
            <span class="badge badge-telat">{{ $p->hari_terlambat }} hari</span>
          @else
            <span class="badge badge-kembali">Tepat waktu</span>
          @endif
        </td>
        <td>Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
        <td>
          <form action="{{ route('siswa.proses.kembalikan', $p->id) }}" method="POST"
                onsubmit="return confirm('Kembalikan buku ini?{{ $p->denda > 0 ? ' Denda yang harus dibayar: Rp ' . number_format($p->denda, 0, ',', '.') : '' }}')">
            @csrf
            <button type="submit" class="btn btn-small">Kembalikan</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;">Kamu tidak sedang meminjam buku.</td></tr>
      @endforelse
    </table>
    <p style="margin-top:12px; font-size:13px; color:#6b6f76;">
      Denda keterlambatan Rp {{ number_format(\App\Models\Peminjaman::DENDA_PER_HARI, 0, ',', '.') }} per hari.
    </p>
  </div>

@endsection