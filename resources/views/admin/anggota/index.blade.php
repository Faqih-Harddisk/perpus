@extends('layouts.app')

@section('title', 'Kelola Anggota')

@section('content')
<div class="navbar">
  <h2>👥 Kelola Anggota</h2>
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
        <input type="text" name="cari" placeholder="Cari nama / NIS / kelas..." value="{{ $keyword }}">
        <button type="submit">Cari</button>
      </form>
      <a href="{{ route('anggota.create') }}" class="btn">+ Tambah Anggota</a>
    </div>
    <table>
      <tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>No. HP</th><th>Username</th><th>Aksi</th></tr>
      @forelse ($siswa as $s)
      <tr>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama_siswa }}</td>
        <td>{{ $s->kelas }}</td>
        <td>{{ $s->no_hp }}</td>
        <td>{{ $s->username }}</td>
        <td>
          <a href="{{ route('anggota.edit', $s->id) }}" class="btn btn-warning btn-small">Edit</a>
          <form action="{{ route('anggota.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus anggota ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-small">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>
      @endforelse
    </table>
  </div>
</div>
@endsection