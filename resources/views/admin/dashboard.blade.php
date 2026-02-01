@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Pasien</h5>
                <h2>{{ $totalPasien }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Doutor</h5>
                <h2>{{ $totalDokter }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Aimoruk</h5>
                <h2>{{ $totalPerabotan }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <canvas id="chartPasienDokter"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ctx1 = document.getElementById('chartPasienDokter').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ['Pasien', 'Dokter'],
            datasets: [{
                label: 'Jumlah',
                data: [{{ $totalPasien }}, {{ $totalDokter }}],
                backgroundColor: ['rgba(75, 192, 192, 0.2)', 'rgba(153, 102, 255, 0.2)'],
                borderColor: ['rgba(75, 192, 192, 1)', 'rgba(153, 102, 255, 1)'],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection