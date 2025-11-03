@extends('layouts.app')

@section('content')
                     <!-- Page Heading -->
                        <h1 class="h3 mb-4 ml-2 text-gray-800">Dashboard</h1>
                        @include ('layouts.halaman')



                    <!-- Chart Container -->

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tamu yang berkunjung</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>

                    <div class="card shadow mb-4 ml-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Guru</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'bar', // bisa diganti: 'line', 'pie', 'doughnut', dll.
        data: {
            labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September','Oktober', 'November', 'Desember'],
            datasets: [{
                label: 'Total Pengunjung',
                data: [120, 190, 300, 500, 250],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.6)',
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection