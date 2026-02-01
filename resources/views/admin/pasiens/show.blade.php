@extends('admin.layout')

@section('title', 'Detail Paciente')

@section('content')
<h2>Detail Paciente</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $pasien->nama }}</h5>
        <p><strong>Tinan:</strong> {{ $pasien->umur }}</p>
        <p><strong>Sexo:</strong> {{ $pasien->jenis_kelamin == 'L' ? 'Mane' : 'Feto' }}</p>
        <p><strong>No HP:</strong> {{ $pasien->no_hp }}</p>
        <p><strong>Hela Fatin:</strong> {{ $pasien->alamat }}</p>
    </div>
</div>

<a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Kansela</a>
@endsection