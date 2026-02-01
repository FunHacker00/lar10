@extends('admin.layout')

@section('title', 'Detail Aimoruk')

@section('content')
<h2>Detail Aimoruk</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $perabotan->nama_barang }}</h5>
        <p><strong>Stok:</strong> {{ $perabotan->jumlah }}</p>
    </div>
</div>

<a href="{{ route('perabotans.index') }}" class="btn btn-secondary">Kansela</a>
@endsection