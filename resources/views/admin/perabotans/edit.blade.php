@extends('admin.layout')

@section('title', 'Edit Aimoruk')

@section('content')
<h2>Edit Aimoruk</h2>

<form method="POST" action="{{ route('perabotans.update', $perabotan) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nama_barang" class="form-label">Naran Aimoruk</label>
        <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $perabotan->nama_barang) }}" required>
        @error('nama_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="jumlah" class="form-label">Stok</label>
        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah', $perabotan->jumlah) }}" required>
        @error('jumlah')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('perabotans.index') }}" class="btn btn-secondary">Kansela</a>
</form>
@endsection