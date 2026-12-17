@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')

@section('content')
<div class="navbar">
  <h2>🔄 Transaksi Peminjaman</h2>
  <div>
    <a href="{{ route('admin.dashboard') }}" style="background:#1e3a5f;">Dashboard</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
      @csrf
      <button type="submit" style="background:#d9534f; margin:0;">Logout</button>
    </form>
  </div>
</div>
<div class="container" style="max-width:1200px;">
  <div class="card">
    @if (session('sukses'))
      <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:10px;">
      <form class="search-box" method="GET" style="max-width:400px; margin:0;">
        @if (!empty($status))
          <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="text" name="cari" placeholder="Cari nama siswa / judul buku..." value="{{ $keyword }}">
        <button type="submit">Cari</button>
      </form>
    

    <div class="filter-tabs">
      <a href="{{ route('transaksi.index', ['cari' => $keyword]) }}"
         class="{{ empty($status) ? 'active' : '' }}">Semua</a>
      <a href="{{ route('transaksi.index', ['status' => 'Dipinjam', 'cari' => $keyword]) }}"
         class="{{ ($status ?? '') == 'Dipinjam' ? 'active' : '' }}">Dipinjam</a>
      <a href="{{ route('transaksi.index', ['status' => 'Dikembalikan', 'cari' => $keyword]) }}"
         class="{{ ($status ?? '') == 'Dikembalikan' ? 'active' : '' }}">Dikembalikan</a>
    </div>

    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('transaksi.export.excel', request()->only(['status', 'cari'])) }}"
           class="btn" style="background:#1d6f42;">📊 Export Excel</a>
        <a href="{{ route('transaksi.export.pdf', request()->only(['status', 'cari'])) }}"
           target="_blank" class="btn" style="background:#c0392b;">📄 Export PDF</a>
        <a href="{{ route('transaksi.create') }}" class="btn">+ Tambah Transaksi</a>
      </div></th>

    <table>
      <tr>
        <th>Siswa</th>
        <th>Buku</th>
        <th>Tgl Pinjam</th>
        <th>Batas Kembali</th>
        <th>Tgl Kembali Aktual</th>
        <th>Status</th>
        <th>Terlambat</th>
        <th>Denda</th>
        <th>Aksi</th>
      </tr>
      @forelse ($peminjaman as $p)
      <tr>
        <td>{{ $p->siswa->nama_siswa }} ({{ $p->siswa->nis }})</td>
        <td>{{ $p->buku->judul }}</td>
        <td>{{ $p->tgl_pinjam }}</td>
        <td>{{ $p->tgl_kembali_rencana }}</td>
        <td>{{ $p->tgl_kembali_aktual ?? '-' }}</td>
        <td>
          @if ($p->status == 'Dipinjam')
            <span class="badge badge-pinjam">Dipinjam</span>
          @else
            <span class="badge badge-kembali">Dikembalikan</span>
          @endif
        </td>
        <td>
          @if ($p->hari_terlambat > 0)
            <span class="badge badge-telat">{{ $p->hari_terlambat }} hari</span>
          @else
            -
          @endif
        </td>
        <td>
          @if ($p->denda > 0)
            <strong>Rp {{ number_format($p->denda, 0, ',', '.') }}</strong>
          @else
            -
          @endif
        </td>
        <td style="white-space:nowrap;">  
          @if ($p->status == 'Dipinjam')
            <form action="{{ route('transaksi.kembali', $p->id) }}" method="POST" style="display:inline;"
            data-confirm="Tandai buku ini sudah kembali?{{ $p->denda > 0 ? ' Denda: Rp ' . number_format($p->denda, 0, ',', '.') : '' }}"
            onsubmit="return confirm(this.dataset.confirm)">
          @csrf
            <button type="submit" class="btn btn-small">Tandai Kembali</button>
            </form>
          @endif

          <a href="{{ route('transaksi.edit', $p->id) }}" class="btn btn-small" style="background:#f0ad4e; color:#111;">Edit</a>

          <form action="{{ route('transaksi.destroy', $p->id) }}" method="POST" style="display:inline;"
                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-small" style="background:#d9534f;">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="9" style="text-align:center;">Belum ada transaksi.</td></tr>
      @endforelse
    </table>
  </div>
</div>
@endsection