@extends('layouts.siswa')

@section('title', 'Pinjam Buku')
@section('page-title', 'Pinjam Buku')

@section('content')

  <div class="card">
    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form class="search-box" method="GET" style="max-width:400px;">
      <input type="text" name="cari" placeholder="Cari judul / kode / pengarang..." value="{{ $keyword }}">
      <button type="submit">Cari</button>
    </form>
    <table>
      <tr><th>Kode</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
      @forelse ($buku as $b)
      <tr>
        <td>{{ $b->kode_buku }}</td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->pengarang }}</td>
        <td>{{ $b->kategori }}</td>
        <td>{{ $b->stok }}</td>
        <td>
          <form action="{{ route('siswa.proses.pinjam') }}" method="POST" onsubmit="return confirm('Pinjam buku ini?')">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $b->id }}">
            <button type="submit" class="btn btn-small">Pinjam</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;">Tidak ada buku yang tersedia.</td></tr>
      @endforelse
    </table>
  </div>

@endsection