<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
</head>
<body>
  <table border="1">
    <thead>
      <tr>
        <th colspan="9" style="font-size:14px; font-weight:bold; text-align:center;">
          LAPORAN TRANSAKSI PEMINJAMAN PERPUSTAKAAN
        </th>
      </tr>
      <tr style="background-color:#1e3a5f; color:#ffffff; font-weight:bold;">
        <th>No</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Judul Buku</th>
        <th>Tgl Pinjam</th>
        <th>Batas Kembali</th>
        <th>Tgl Kembali Aktual</th>
        <th>Status</th>
        <th>Denda (Rp)</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($peminjaman as $p)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->siswa->nis ?? '-' }}</td>
        <td>{{ $p->siswa->nama_siswa ?? '-' }}</td>
        <td>{{ $p->buku->judul ?? '-' }}</td>
        <td>{{ $p->tgl_pinjam }}</td>
        <td>{{ $p->tgl_kembali_rencana }}</td>
        <td>{{ $p->tgl_kembali_aktual ?? '-' }}</td>
        <td>{{ $p->status }}</td>
        <td>{{ $p->denda ?? 0 }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>