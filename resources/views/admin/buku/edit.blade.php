@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="navbar">
  <h2>Edit Buku</h2>
  <div><a href="{{ route('buku.index') }}" style="background:#1e3a5f;">Kembali</a></div>
</div>
<div class="container">
  <div class="card" style="max-width:500px;">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul style="margin-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
      @csrf
      @method('PUT')
      <label>Kode Buku</label>
      <input type="text" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" required>
      <label>Judul</label>
      <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" required>
      <label>Pengarang</label>
      <input type="text" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}">
      <label>Penerbit</label>
      <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}">
      <label>Tahun Terbit</label>
      <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
      <label>Kategori</label>
      <input type="text" name="kategori" value="{{ old('kategori', $buku->kategori) }}">
      <label>Stok</label>
      <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
      <button type="submit">Update</button>
    </form>
  </div>
</div>
@endsection