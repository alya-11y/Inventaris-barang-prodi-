@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Test Tambah Barang</h2>
    <form method="POST" action="/test-barang" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Barang</label>
            <input name="nama_barang" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kode Barang</label>
            <input name="kode_barang" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <input name="kategori" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Lokasi</label>
            <input name="lokasi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kondisi</label>
            <select name="kondisi" class="form-control">
                <option value="baik">Baik</option>
                <option value="rusak">Rusak</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection