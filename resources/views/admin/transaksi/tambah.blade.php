@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="navbar">
  <h2>Tambah Transaksi</h2>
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
    <form action="{{ route('transaksi.store') }}" method="POST">
      @csrf
      <label>Siswa</label>
      <select name="siswa_id" required>
        <option value="">-- Pilih siswa --</option>
        @foreach ($siswa as $s)
          <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
            {{ $s->nama_siswa }} ({{ $s->nis }})
          </option>
        @endforeach
      </select>

      <label>Buku (hanya yang stoknya tersedia)</label>
      <select name="buku_id" required>
        <option value="">-- Pilih buku --</option>
        @foreach ($buku as $b)
          <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
            {{ $b->judul }} (stok: {{ $b->stok }})
          </option>
        @endforeach
      </select>

      <label>Tanggal Pinjam (otomatis hari ini)</label>
      <input type="date" name="tgl_pinjam" value="{{ now()->toDateString() }}"
             min="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required>

      <label>Batas Kembali</label>
      <input type="date" name="tgl_kembali_rencana"
             value="{{ old('tgl_kembali_rencana', now()->addDays(7)->toDateString()) }}"
             min="{{ now()->toDateString() }}" required>

      <button type="submit">Simpan</button>
    </form>
  </div>
</div>
@endsection