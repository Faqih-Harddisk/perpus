<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->cari;

        $buku = Buku::when($keyword, function ($query) use ($keyword) {
                $query->where('judul', 'like', "%$keyword%")
                      ->orWhere('kode_buku', 'like', "%$keyword%")
                      ->orWhere('pengarang', 'like', "%$keyword%");
            })
            ->orderBy('judul')
            ->get();

        return view('admin.buku.index', compact('buku', 'keyword'));
    }

    public function create()
    {
        return view('admin.buku.tambah');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'kode_buku' => 'required|unique:bukus,kode_buku',
        'judul' => 'required',
        'pengarang' => 'nullable',
        'penerbit' => 'nullable',
        'tahun_terbit' => 'nullable|integer',
        'kategori' => 'nullable',
        'stok' => 'required|integer|min:0',
    ]);

    Buku::create($data);

    return redirect()->route('buku.index')->with('sukses', 'Buku berhasil ditambahkan.');
}

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

   public function update(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $request->validate([
        'kode_buku' => 'required|unique:bukus,kode_buku,' . $id,
        'judul' => 'required',
        'stok' => 'required|integer|min:0',
    ]);

    $buku->update($request->all());

    return redirect()->route('buku.index')->with('sukses', 'Buku berhasil diupdate.');
}
    public function destroy($id)
    {
        Buku::findOrFail($id)->delete();
        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil dihapus.');
    }
}