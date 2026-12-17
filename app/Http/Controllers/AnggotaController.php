<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->cari;

        $siswa = Siswa::when($keyword, function ($query) use ($keyword) {
                $query->where('nama_siswa', 'like', "%$keyword%")
                      ->orWhere('nis', 'like', "%$keyword%")
                      ->orWhere('kelas', 'like', "%$keyword%");
            })
            ->orderBy('id')
            ->get();

        return view('admin.anggota.index', compact('siswa', 'keyword'));
    }

    public function create()
    {
        return view('admin.anggota.tambah');
    }

    public function store(Request $request)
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

        return redirect()->route('anggota.index')->with('sukses', 'Anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('admin.anggota.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $id,
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'username' => 'required|unique:siswas,username,' . $id,
        ]);

        $data = $request->only(['nis', 'nama_siswa', 'kelas', 'no_hp', 'alamat', 'username']);

        if ($request->filled('password')) {
            $data['password'] = password_hash($request->password, PASSWORD_DEFAULT);
        }

        $siswa->update($data);

        return redirect()->route('anggota.index')->with('sukses', 'Anggota berhasil diupdate.');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->route('anggota.index')->with('sukses', 'Anggota berhasil dihapus.');
    }
}          