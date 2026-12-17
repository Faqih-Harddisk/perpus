@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="navbar">
  <h2>📚 Dashboard Admin — {{ session('nama') }}</h2>
  <div>
    <a href="{{ route('buku.index') }}" style="background:#1e3a5f;">Data Buku</a>
    <a href="{{ route('anggota.index') }}" style="background:#1e3a5f;">Kelola Anggota</a>
    <a href="{{ route('transaksi.index') }}" style="background:#1e3a5f;">Transaksi</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
      @csrf
      <button type="submit" style="background:#d9534f; margin:0;">Logout</button>
    </form>
  </div>
</div>
<div class="container">
  <h2 style="margin-bottom:15px; color:#1e3a5f;">Selamat datang, {{ session('nama') }} 👋</h2>
  <div class="menu-grid">
    <a href="{{ route('buku.index') }}" class="menu-tile">
      <span class="menu-icon">📖</span>
      <span class="menu-label">Kelola Data Buku</span>
    </a>
    <a href="{{ route('anggota.index') }}" class="menu-tile">
      <span class="menu-icon">👥</span>
      <span class="menu-label">Kelola Anggota</span>
    </a>
    <a href="{{ route('transaksi.index') }}" class="menu-tile">
      <span class="menu-icon">🔄</span>
      <span class="menu-label">Lihat Transaksi</span>
    </a>
  </div>
</div>
@endsection