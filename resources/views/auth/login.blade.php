@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-wrap">
  <div class="login-box">
    <h1>📚 Perpustakaan Digital</h1>
    <p class="sub">Sistem Peminjaman Buku Sekolah</p>

    <div class="tabs">
      <a href="{{ route('login.siswa') }}" class="{{ $mode == 'siswa' ? 'active' : '' }}">Login Siswa</a>
      <a href="{{ route('login.admin') }}" class="{{ $mode == 'admin' ? 'active' : '' }}">Login Admin</a>
    </div>

    @if ($errors->has('login'))
      <div class="alert alert-danger">{{ $errors->first('login') }}</div>
    @endif

    @if (session('sukses'))
      <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if ($mode == 'siswa')
      <form action="{{ route('proses.login.siswa') }}" method="POST" autocomplete="off">
        @csrf
        <label>Username</label>
        <input type="text" name="username" autocomplete="off" required>
        <label>Password</label>
        <input type="password" name="password" autocomplete="new-password" required>
        <button type="submit" style="width:100%">Login sebagai Siswa</button>
      </form>
      <p style="text-align:center; margin-top:15px; font-size:13px;">
        Belum jadi anggota? <a href="{{ route('daftar') }}">Daftar Anggota</a>
      </p>
    @else
      <form action="{{ route('proses.login.admin') }}" method="POST" autocomplete="off">
        @csrf
        <label>Username</label>
        <input type="text" name="username" autocomplete="off" required>
        <label>Password</label>
        <input type="password" name="password" autocomplete="new-password" required>
        <button type="submit" style="width:100%">Login sebagai Admin</button>
      </form>
      <p style="text-align:center; margin-top:15px; font-size:13px;">
        Belum punya akun admin? <a href="{{ route('daftar.admin') }}">Daftar Admin</a>
      </p>
    @endif
  </div>
</div>
@endsection