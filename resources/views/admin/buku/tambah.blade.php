@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="navbar">
  <h2>Tambah Buku</h2>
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
    <form action="{{ route('buku.store') }}" method="POST">
      @csrf
      <label>Kode Buku</label>
      <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" required>
      <label>Judul</label>
      <input type="text" name="judul" value="{{ old('judul') }}" required>
      <label>Pengarang</label>
      <input type="text" name="pengarang" value="{{ old('pengarang') }}">
      <label>Penerbit</label>
      <input type="text" name="penerbit" value="{{ old('penerbit') }}">
      <label>Tahun Terbit</label>
      <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" min="1900" max="2100">
      <label>Kategori</label>
      <input type="text" name="kategori" value="{{ old('kategori') }}">
      <label>Stok</label>
      <input type="number" name="stok" value="{{ old('stok') }}" min="0" required>
      <button type="submit">Simpan</button>
    </form>
  </div>
</div>
@endsection