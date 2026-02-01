@extends('admin.layout')

@section('title', 'Detail Doutor')

@section('content')
<h2>Detail Doutor</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $dokter->nama }}</h5>
        <p><strong>Spesialis:</strong> {{ $dokter->spesialis }}</p>
        <p><strong>No HP:</strong> {{ $dokter->no_hp }}</p>
        <p><strong>Hela Fatin:</strong> {{ $dokter->alamat }}</p>
    </div>
</div>

<a href="{{ route('dokters.index') }}" class="btn btn-secondary">Kansela</a>
@endsection