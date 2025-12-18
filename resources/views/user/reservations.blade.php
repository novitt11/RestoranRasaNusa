@extends('templates.app')

@section('title', 'My Reservations - RasaNusa')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">My Reservations</h2>

    @if($reservations->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tamu</th>
                        <th>Catatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</td>
                            <td>{{ $reservation->reservation_time }}</td>
                            <td>{{ $reservation->total_guest }}</td>
                            <td>{{ $reservation->note ?: '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $reservation->status == 'accepted' ? 'success' : 'danger' }}">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            <p>You have no reservations yet. <a href="{{ route('user.reservation') }}">Make a reservation</a></p>
        </div>
    @endif
</div>
@endsection
