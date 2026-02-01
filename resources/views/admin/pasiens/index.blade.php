@extends('admin.layout')

@section('title', 'Paciente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Paciente</h2>
    <a href="{{ route('pasiens.create') }}" class="btn btn-primary">Registru Paciente</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari pasien..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Naran</th>
            <th>Tinan</th>
            <th>Sexo</th>
            <th>No HP</th>
            <th>Hela Fatin</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $pasien)
        <tr>
            <td>{{ $pasien->id }}</td>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->umur }}</td>
            <td>{{ $pasien->jenis_kelamin == 'L' ? 'Mane' : 'Feto' }}</td>
            <td>{{ $pasien->no_hp }}</td>
            <td>{{ $pasien->alamat }}</td>
            <td>
                <a href="{{ route('pasiens.show', $pasien) }}" class="btn btn-sm btn-info">Hare</a>
                <a href="{{ route('pasiens.edit', $pasien) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('pasiens.destroy', $pasien) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Tidak ada data pasien.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $pasiens->appends(request()->query())->links() }}
@endsection