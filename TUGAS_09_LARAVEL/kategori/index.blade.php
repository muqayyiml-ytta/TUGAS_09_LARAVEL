<h2>Data Kategori</h2>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Nama Kategori</th><th>Keterangan</th></tr>
    @foreach($data as $row)
    <tr><td>{{ $row->id }}</td><td>{{ $row->nama_kategori }}</td><td>{{ $row->keterangan }}</td></tr>
    @endforeach
</table>