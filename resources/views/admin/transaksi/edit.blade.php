@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="navbar">
  <h2>Edit Transaksi</h2>
  <div><a href="{{ route('transaksi.index') }}" style="background:#1e3a5f;">Kembali</a></div>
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
    <form action="{{ route('transaksi.update', $peminjaman->id) }}" method="POST">
      @csrf
      @method('PUT')

      <label>Siswa</label>
      <input type="text" value="{{ $peminjaman->siswa->nama_siswa }} ({{ $peminjaman->siswa->nis }})" disabled>

      <label>Buku</label>
      <input type="text" value="{{ $peminjaman->buku->judul }}" disabled>

      <label>Tanggal Pinjam (tidak bisa diubah)</label>
      <input type="date" value="{{ $peminjaman->tgl_pinjam }}" disabled>

      <label>Batas Kembali</label>
      <input type="date" name="tgl_kembali_rencana"
             value="{{ old('tgl_kembali_rencana', $peminjaman->tgl_kembali_rencana) }}"
             min="{{ $peminjaman->tgl_pinjam }}" required>

      <label>Status</label>
      <select name="status" required>
        <option value="Dipinjam" {{ old('status', $peminjaman->status) == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
        <option value="Dikembalikan" {{ old('status', $peminjaman->status) == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
      </select>
      <p style="font-size:12px; color:#6b6f76; margin-top:6px;">
        Mengubah status akan menyesuaikan stok buku secara otomatis.
      </p>

      <button type="submit">Update</button>
    </form>
  </div>
</div>
@endsection