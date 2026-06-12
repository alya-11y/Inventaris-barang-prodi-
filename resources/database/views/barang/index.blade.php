@extends('layouts.app')

@section('content')

<h3>Data Barang</h3>

<a href="/export-pdf" class="btn btn-danger mb-3">Export PDF</a>

<form method="POST" action="/barang" enctype="multipart/form-data">
@csrf

<input name="nama_barang" class="form-control mb-2" placeholder="Nama Barang">
<input name="kode_barang" class="form-control mb-2" placeholder="Kode">
<input name="kategori" class="form-control mb-2" placeholder="Kategori">
<input name="lokasi" class="form-control mb-2" placeholder="Lokasi">

<select name="kondisi" class="form-control mb-2">
<option value="baik">Baik</option>
<option value="rusak">Rusak</option>
</select>

<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-primary">Tambah</button>
</form>

<hr>

<table class="table table-bordered">
<tr>
<th>Nama</th>
<th>Status</th>
<th>QR</th>
<th>Aksi</th>
</tr>

@foreach($barangs as $b)
<tr>
<td>{{ $b->nama_barang }}</td>

<td>
<span class="badge bg-{{ $b->status=='tersedia'?'success':'warning' }}">
{{ $b->status }}
</span>
</td>

<td>
{!! QrCode::size(60)->generate($b->kode_barang) !!}
</td>

<td>
<form method="POST" action="/barang/{{ $b->id }}">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach

</table>

@endsection