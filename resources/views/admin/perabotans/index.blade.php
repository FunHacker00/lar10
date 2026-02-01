@extends('admin.layout')

@section('title', 'Aimoruk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Aimoruk</h2>
    <a href="{{ route('perabotans.create') }}" class="btn btn-primary">Registu Aimoruk</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari perabotan..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Naran Aimoruk</th>
            <th>Stok</th>
            <th>Aksaun</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perabotans as $perabotan)
        <tr>
            <td>{{ $perabotan->id }}</td>
            <td>{{ $perabotan->nama_barang }}</td>
            <td>{{ $perabotan->jumlah }}</td>
            <td>
                <a href="{{ route('perabotans.show', $perabotan) }}" class="btn btn-sm btn-info">Hare</a>
                <a href="{{ route('perabotans.edit', $perabotan) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('perabotans.destroy', $perabotan) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hamos</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Tidak ada data perabotan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $perabotans->appends(request()->query())->links() }}
@endsection