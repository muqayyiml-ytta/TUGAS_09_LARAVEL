<h2>Data Barang (Relasi Tabel)</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Kode</th><th>Nama Barang</th>
        <th>Kategori</th><th>Satuan</th><th>Lokasi</th><th>Jumlah</th>
    </tr>
    @foreach($data as $row)
    <tr>
        <td>{{ $row->id }}</td>
        <td>{{ $row->kode_barang }}</td>
        <td>{{ $row->nama_barang }}</td>
        <td>{{ $row->kategori->nama_kategori }}</td>
        <td>{{ $row->satuan->nama_satuan }}</td>
        <td>{{ $row->lokasi->nama_lokasi }}</td>
        <td>{{ $row->jumlah }}</td>
    </tr>
    @endforeach
</table>