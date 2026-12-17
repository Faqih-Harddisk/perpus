<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;

class AuthController extends Controller
{
    const KODE_ADMIN = 'ADMIN-PERPUS-2026';

    public function showLoginSiswa()
    {
        return view('auth.login', ['mode' => 'siswa']);
    }

    public function showLoginAdmin()
    {
        return view('auth.login', ['mode' => 'admin']);
    }

    public function loginSiswa(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $siswa = Siswa::where('username', $request->username)->first();

        if ($siswa && password_verify($request->password, $siswa->password)) {
            session([
                'role' => 'siswa',
                'siswa_id' => $siswa->id,
                'nama' => $siswa->nama_siswa,
                'nis' => $siswa->nis,
                'kelas' => $siswa->kelas,
            ]);
            return redirect()->route('siswa.dashboard');
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = User::where('email', $request->username)->orWhere('name', $request->username)->first();

        if ($admin && password_verify($request->password, $admin->password)) {
            session([
                'role' => 'admin',
                'admin_id' => $admin->id,
                'nama' => $admin->name,
            ]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function showRegister()
    {
        return view('auth.daftar');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'username' => 'required|unique:siswas,username',
            'password' => 'required|min:6',
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'username' => $request->username,
            'password' => password_hash($request->password, PASSWORD_DEFAULT),
        ]);

        return redirect()->route('login.siswa')->with('sukses', 'Pendaftaran berhasil, silakan login.');
    }

    public function showRegisterAdmin()
    {
        return view('auth.daftar-admin');
    }

    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'kode_admin' => 'required',
        ]);

        if ($request->kode_admin !== self::KODE_ADMIN) {
            return back()
                ->withErrors(['kode_admin' => 'Kode registrasi admin salah.'])
                ->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => password_hash($request->password, PASSWORD_DEFAULT),
        ]);

        return redirect()->route('login.admin')->with('sukses', 'Admin berhasil didaftarkan, silakan login.');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login.siswa');
    }
}
    