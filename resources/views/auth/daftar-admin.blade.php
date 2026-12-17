@extends('layouts.app')

@section('title', 'Daftar Admin')

@section('content')
<div class="login-wrap">
  <div class="login-box" style="width:420px;">
    <h1>Daftar Admin</h1>
    <p class="sub">Khusus petugas perpustakaan. Butuh kode registrasi.</p>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul style="margin-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('proses.daftar.admin') }}" method="POST" autocomplete="off">
      @csrf
      <label>Nama / Username</label>
      <input type="text" name="name" value="{{ old('name') }}" autocomplete="off" required>
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email') }}" autocomplete="off" required>
      <label>Password</label>
      <input type="password" name="password" autocomplete="new-password" required>
      <label>Kode Registrasi Admin</label>
      <input type="password" name="kode_admin" autocomplete="off" required>
      <button type="submit" style="width:100%">Daftar Admin</button>
    </form>
    <p style="text-align:center; margin-top:15px; font-size:13px;">
      Sudah punya akun? <a href="{{ route('login.admin') }}">Login Admin</a>
    </p>
  </div>
</div>
@endsection