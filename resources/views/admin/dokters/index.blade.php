@extends('admin.layout')

@section('title', 'Doutor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Doutor</h2>
    <a href="{{ route('dokters.create') }}" class="btn btn-primary">Registu Doutor</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari dokter..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Naran</th>
            <th>Spesialis</th>
            <th>No HP</th>
            <th>Hela Fatin</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dokters as $dokter)
        <tr>
            <td>{{ $dokter->id }}</td>
            <td>{{ $dokter->nama }}</td>
            <td>{{ $dokter->spesialis }}</td>
            <td>{{ $dokter->no_hp }}</td>
            <td>{{ $dokter->alamat }}</td>
            <td>
                <a href="{{ route('dokters.show', $dokter) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('dokters.edit', $dokter) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('dokters.destroy', $dokter) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data dokter.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $dokters->appends(request()->query())->links() }}
@endsection