<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Portal Siswa')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="siswa-layout">

<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-icon">📚</div>
    <div>
      <div class="sidebar-brand-title">Perpustakaan</div>
      <div class="sidebar-brand-sub">PORTAL SISWA</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
      <span>🏠</span> Beranda
    </a>
    <a href="{{ route('siswa.pinjam') }}" class="{{ request()->routeIs('siswa.pinjam') ? 'active' : '' }}">
      <span>📖</span> Pinjam Buku
    </a>
    <a href="{{ route('siswa.kembalikan') }}" class="{{ request()->routeIs('siswa.kembalikan') ? 'active' : '' }}">
      <span>↩️</span> Kembalikan Buku
    </a>
    <a href="{{ route('siswa.riwayat') }}" class="{{ request()->routeIs('siswa.riwayat') ? 'active' : '' }}">
      <span>📜</span> Riwayat Peminjaman
    </a>
  </nav>

  <div class="sidebar-profile">
    <div class="sidebar-profile-avatar">🎓</div>
    <div>
      <div class="sidebar-profile-name">{{ session('nama') }}</div>
      <div class="sidebar-profile-detail">NIS: {{ session('nis') }}</div>
      <div class="sidebar-profile-detail">Kelas {{ session('kelas') }}</div>
    </div>
  </div>
</aside>

<div class="main-area">
  <header class="main-header">
    <h2>@yield('page-title', 'Dashboard')</h2>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-danger btn-small">Logout</button>
    </form>
  </header>

  <main class="main-content">
    @if (session('sukses'))
      <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @yield('content')
  </main>
</div>

</body>
</html>