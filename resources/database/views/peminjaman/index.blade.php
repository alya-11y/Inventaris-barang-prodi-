@extends('layouts.app')

@section('content')

<h3>Peminjaman</h3>

<form method="POST" action="/peminjaman">
@csrf

<select name="barang_id" class="form-control mb-2">
@foreach(App\Models\Barang::where('status','tersedia')->get() as $b)
<option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
@endforeach
</select>

<button class="btn btn-primary">Pinjam</button>
</form>

<hr>

<table class="table">
<tr>
<th>Barang</th>
<th>Status</th>
<th>Aksi</th>
</tr>

@foreach($data as $p)
<tr>
<td>{{ $p->barang->nama_barang }}</td>

<td>
<span class="badge bg-{{ $p->status=='dipinjam'?'warning':'success' }}">
{{ $p->status }}
</span>
</td>

<td>
@if($p->status=='dipinjam')
<form method="POST" action="/kembali/{{ $p->id }}">
@csrf
<button class="btn btn-success btn-sm">Kembalikan</button>
</form>
@endif
</td>

</tr>
@endforeach

</table>

@endsection