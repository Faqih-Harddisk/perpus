@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
<div class="navbar">
  <h2>📚 Kelola Data Buku</h2>
  <div>
    <a href="{{ route('admin.dashboard') }}" style="background:#1e3a5f;">Dashboard</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
      @csrf
      <button type="submit" style="background:#d9534f; margin:0;">Logout</button>
    </form>
  </div>
</div>
<div class="container">
  <div class="card">
    <div class="top-actions">
      <form class="search-box" method="GET" style="flex:1; max-width:400px;">
        <input type="text" name="cari" placeholder="Cari judul / kode / pengarang..." value="{{ $keyword }}">
        <button type="submit">Cari</button>
      </form>
      <a href="{{ route('buku.create') }}" class="btn">+ Tambah Buku</a>
    </div>
    <table>
      <tr><th>Kode</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
      @forelse ($buku as $b)
      <tr>
        <td>{{ $b->kode_buku }}</td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->pengarang }}</td>
        <td>{{ $b->penerbit }}</td>
        <td>{{ $b->tahun_terbit }}</td>
        <td>{{ $b->kategori }}</td>
        <td>{{ $b->stok }}</td>
        <td>
          <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-warning btn-small">Edit</a>
          <form action="{{ route('buku.destroy', $b->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus buku ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-small">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;">Tidak ada data.</td></tr>
      @endforelse
    </table>
  </div>
</div>
@endsection
