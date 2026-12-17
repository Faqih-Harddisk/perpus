@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="navbar">
  <h2>Tambah Anggota</h2>
  <div><a href="{{ route('anggota.index') }}" style="background:#1e3a5f;">Kembali</a></div>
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
    <form action="{{ route('anggota.store') }}" method="POST" autocomplete="off">
      @csrf
      <label>NIS</label>
      <input type="text" name="nis" value="{{ old('nis') }}" required>
      <label>Nama</label>
      <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" required>
      <label>Kelas</label>
      <input type="text" name="kelas" value="{{ old('kelas') }}" required>
      <label>No. HP</label>
      <input type="text" name="no_hp" value="{{ old('no_hp') }}">
      <label>Alamat</label>
      <input type="text" name="alamat" value="{{ old('alamat') }}">
      <label>Username</label>
      <input type="text" name="username" value="{{ old('username') }}" autocomplete="off" required>
      <label>Password</label>
      <input type="password" name="password" autocomplete="new-password" required>
      <button type="submit">Simpan</button>
    </form>
  </div>
</div>
@endsection