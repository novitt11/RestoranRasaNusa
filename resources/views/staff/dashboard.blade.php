@extends('templates.app')

@section('title', 'Dashboard Staff - RasaNusa')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Dashboard Staff - RasaNusa</h2>

    <div class="row">
        <!-- Promo Management -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-percent fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Promo</h5>
                    <p class="card-text">Buat dan kelola promo diskon untuk menu restoran</p>
                    <a href="{{ route('staff.promo.index') }}" class="btn btn-primary">Kelola Promo</a>
                </div>
            </div>
        </div>

        <!-- Reservation Management -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Kelola Reservasi</h5>
                    <p class="card-text">Lihat dan kelola reservasi meja dari pelanggan</p>
                    <a href="{{ route('staff.reservations.index') }}" class="btn btn-success">Kelola Reservasi</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Reservasi Terbaru</h5>
        </div>
        <div class="card-body">
            @if($recentReservations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Jumlah Orang</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->user->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</td>
                                    <td>{{ $reservation->reservation_time }}</td>
                                    <td>{{ $reservation->total_guest }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reservation->status == 'accepted' ? 'success' : ($reservation->status == 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('staff.reservations.edit', $reservation) }}" class="btn btn-sm btn-primary">Ubah Status</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Belum ada reservasi.</p>
            @endif
        </div>
    </div>
</div>
@endsection
