<h2>Data Lokasi</h2>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Nama Lokasi</th><th>Keterangan</th></tr>
    @foreach($data as $row)
    <tr><td>{{ $row->id }}</td><td>{{ $row->nama_lokasi }}</td><td>{{ $row->keterangan }}</td></tr>
    @endforeach
</table>