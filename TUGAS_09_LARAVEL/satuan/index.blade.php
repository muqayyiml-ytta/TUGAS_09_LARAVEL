<h2>Data Satuan</h2>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Nama Satuan</th><th>Keterangan</th></tr>
    @foreach($data as $row)
    <tr><td>{{ $row->id }}</td><td>{{ $row->nama_satuan }}</td><td>{{ $row->keterangan }}</td></tr>
    @endforeach
</table>