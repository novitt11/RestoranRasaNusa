@extends('templates.app')

@section('title', 'Reservasi Meja - RasaNusa')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Reservasi Meja</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.reservation.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="reservation_date" class="form-label">Tanggal Reservasi</label>
                            <input type="date" class="form-control @error('reservation_date') is-invalid @enderror" id="reservation_date" name="reservation_date" value="{{ old('reservation_date') }}" min="{{ date('Y-m-d') }}" required>
                            @error('reservation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="reservation_time" class="form-label">Jam Reservasi</label>
                            <input type="time" class="form-control @error('reservation_time') is-invalid @enderror" id="reservation_time" name="reservation_time" value="{{ old('reservation_time') }}" required>
                            @error('reservation_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_guest" class="form-label">Jumlah Orang</label>
                            <input type="number" class="form-control @error('total_guest') is-invalid @enderror" id="total_guest" name="total_guest" value="{{ old('total_guest') }}" min="1" required>
                            @error('total_guest')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3">{{ old('note') }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">Kirim Reservasi</button>
                            <a href="{{ route('user.home') }}" class="btn btn-secondary btn-lg ms-2">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
