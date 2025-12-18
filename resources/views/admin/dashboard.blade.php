@extends('templates.app')


@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1>Dashboard Admin</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Menu</h5>
                    <h2>{{ \App\Models\Menu::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Kategori</h5>
                    <h2>{{ \App\Models\Category::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total User</h5>
                    <h2>{{ \App\Models\User::where('role', 'user')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Staff</h5>
                    <h2>{{ \App\Models\User::where('role', 'staff')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Menu Category Terlaris</h5>
                </div>
                <div class="card-body">
                    <canvas id="menuChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Status Reservasi</h5>
                </div>
                <div class="card-body">
                    <canvas id="reservationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Menu Terlaris Chart
    var menuCtx = document.getElementById('menuChart').getContext('2d');
    var menuChart = new Chart(menuCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($menuLabels ?? []) !!},
            datasets: [{
                label: 'Jumlah Terjual',
                data: {!! json_encode($menuData ?? []) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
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

    // Reservation Status Chart
    var reservationCtx = document.getElementById('reservationChart').getContext('2d');
    var reservationChart = new Chart(reservationCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($reservationLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($reservationData ?? []) !!},
                backgroundColor: [
                    'rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 205, 86, 0.5)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
});
</script>
@endpush
@endsection
