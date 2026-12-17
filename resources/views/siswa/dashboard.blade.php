@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Beranda')

@section('content')

  <div class="welcome-banner">
    <span class="badge-aktif">✅ Akses Mandiri Aktif</span>
    <h1>Selamat Datang, {{ session('nama') }} 👋</h1>
    <p>Portal Layanan Mandiri Perpustakaan Sekolah</p>
  </div>

  <div class="stat-row">
    <div class="stat-card">
      <div class="stat-icon">📖</div>
      <div>
        <div class="stat-number">{{ $totalDipinjam }}</div>
        <div class="stat-label">Buku sedang kamu pinjam</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon {{ $totalDenda > 0 ? 'stat-icon-merah' : '' }}">💰</div>
      <div>
        <div class="stat-number" style="{{ $totalDenda > 0 ? 'color:#d9534f;' : 'color:#006c49;' }}">
          Rp {{ number_format($totalDenda, 0, ',', '.') }}
        </div>
        <div class="stat-label">
          {{ $totalDenda > 0 ? 'Total denda keterlambatan' : 'Bebas denda' }}
        </div>
      </div>
    </div>
  </div>

  <div class="menu-grid">
    <a href="{{ route('siswa.pinjam') }}" class="menu-tile green">
      <span class="menu-icon">📖</span>
      <span class="menu-label">Pinjam Buku</span>
    </a>
    <a href="{{ route('siswa.kembalikan') }}" class="menu-tile green">
      <span class="menu-icon">↩️</span>
      <span class="menu-label">Kembalikan Buku</span>
    </a>
    <a href="{{ route('siswa.riwayat') }}" class="menu-tile green">
      <span class="menu-icon">📜</span>
      <span class="menu-label">Riwayat Peminjaman</span>
    </a>
  </div>

@endsection