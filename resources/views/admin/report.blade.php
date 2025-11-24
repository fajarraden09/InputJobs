@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Laporan & Grafik Pendaftar</h2>

        <h4 class="mt-4">Report Summary Jumlah Pendaftar Per Departemen</h4>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Departemen</th>
                    <th>Total Kuota</th>
                    <th>Diterima</th>
                    <th>Ditolak</th>
                    <th>Sisa Kuota</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportDept as $row)
                    <tr>
                        <td>{{ $row['name'] }}</td>
                        <td>{{ $row['quota'] }}</td>
                        <td>{{ $row['accepted'] }}</td>
                        <td>{{ $row['rejected'] }}</td>
                        <td>{{ $row['sisa'] }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td><strong>Grand Total</strong></td>
                    <td><strong>{{ $reportDept->sum('quota') }}</strong></td>
                    <td><strong>{{ $reportDept->sum('accepted') }}</strong></td>
                    <td><strong>{{ $reportDept->sum('rejected') }}</strong></td>
                    <td><strong>{{ $reportDept->sum('sisa') }}</strong></td>
                </tr>
            </tbody>
        </table>

        <h4 class="mt-5">Report Status Pendaftar</h4>
        <table class="table table-bordered w-50">
            <tr>
                <td>Diterima (Approve)</td>
                <td>{{ $statusSummary['accepted'] }}</td>
            </tr>
            <tr>
                <td>Ditolak (Reject)</td>
                <td>{{ $statusSummary['rejected'] }}</td>
            </tr>
            <tr>
                <td><strong>Grand Total</strong></td>
                <td><strong>{{ $statusSummary['total'] }}</strong></td>
            </tr>
        </table>

        <div class="row mt-5">
            <div class="col-md-6">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="col-md-6">
                <canvas id="deptChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. GRAFIK STATUS
        new Chart(document.getElementById('statusChart'), {
            type: 'pie',
            data: {
                labels: ['Diterima', 'Ditolak'],
                datasets: [{
                    data: [{{ $statusSummary['accepted'] }}, {{ $statusSummary['rejected'] }}],
                    backgroundColor: ['#28a745', '#dc3545']
                }]
            }
        });

        // 2. GRAFIK PER DEPARTEMEN
        const deptNames = {!! json_encode($reportDept->pluck('name')) !!};
        const deptAcc = {!! json_encode($reportDept->pluck('accepted')) !!};
        const deptRej = {!! json_encode($reportDept->pluck('rejected')) !!};

        new Chart(document.getElementById('deptChart'), {
            type: 'bar',
            data: {
                labels: deptNames,
                datasets: [
                    { label: 'Diterima', data: deptAcc, backgroundColor: '#28a745' },
                    { label: 'Ditolak', data: deptRej, backgroundColor: '#dc3545' }
                ]
            },
            options: {
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
@endsection