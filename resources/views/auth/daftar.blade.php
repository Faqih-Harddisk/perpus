@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
<div class="login-wrap">
  <div class="login-box" style="width:420px;">
    <h1>Daftar Anggota</h1>
    <p class="sub">Isi data untuk menjadi anggota perpustakaan</p>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul style="margin-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('proses.daftar') }}" method="POST" autocomplete="off">
      @csrf
      <label>NIS</label>
      <input type="text" name="nis" value="{{ old('nis') }}" required>
      <label>Nama Lengkap</label>
      <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" required>
      <label>Kelas</label>
      <input type="text" name="kelas" value="{{ old('kelas') }}" required placeholder="cth: XII RPL 1">
      <label>No. HP</label>
      <input type="text" name="no_hp" value="{{ old('no_hp') }}">
      <label>Alamat</label>
      <input type="text" name="alamat" value="{{ old('alamat') }}">
      <label>Username</label>
      <input type="text" name="username" value="{{ old('username') }}" autocomplete="off" required>
      <label>Password</label>
      <input type="password" name="password" autocomplete="new-password" required>
      <button type="submit" style="width:100%">Daftar</button>
    </form>
    <p style="text-align:center; margin-top:15px; font-size:13px;">
      Sudah punya akun? <a href="{{ route('login.siswa') }}">Login di sini</a>
    </p>
  </div>
</div>
@endsection