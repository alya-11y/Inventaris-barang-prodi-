<h3>Laporan Barang</h3>

<table border="1" width="100%">
<tr>
<th>Nama</th>
<th>Status</th>
</tr>

@foreach($data as $b)
<tr>
<td>{{ $b->nama_barang }}</td>
<td>{{ $b->status }}</td>
</tr>
@endforeach

</table>