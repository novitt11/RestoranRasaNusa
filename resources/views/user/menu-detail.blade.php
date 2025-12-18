@extends('templates.app')

@section('title', 'Detail Menu - RasaNusa')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6 d-flex justify-content-center">
            @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="img-fluid rounded shadow-sm">
            @else
                <img src="https://via.placeholder.com/500x400" alt="No Image" class="img-fluid rounded shadow-sm">
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $menu->name }}</h1>
            <p class="text-muted">{{ $menu->category->name ?? 'No Category' }}</p>
            <p class="lead">{{ $menu->description }}</p>
            <h3 class="text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</h3>

            <div class="d-flex mt-3">
            @if($promos->count() > 0)
            <div class="me-2">
                <h5>Promo Tersedia:</h5>
                <form action="{{ route('user.transaction.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <div class="mb-3">
                        <select name="promo_id" class="form-select">
                            <option value="">Pilih Promo (Opsional)</option>
                            @foreach($promos as $promo)
                                <option value="{{ $promo->id }}">
                                    {{ $promo->promo_name }} -
                                    @if($promo->discount_type === 'percentage')
                                        {{ $promo->discount_value }}% off
                                    @else
                                        Rp {{ number_format($promo->discount_value, 0, ',', '.') }} off
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">Bayar Sekarang</button>
                </form>
            </div>
            @else
            <form action="{{ route('user.transaction.store') }}" method="POST" class="me-2">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                <button type="submit" class="btn btn-success btn-lg">Bayar Sekarang</button>
            </form>
            @endif
        </div>
        <div>
            <a href="{{ route('user.menu') }}" class="btn btn-secondary btn-lg mt-4">Kembali ke Menu</a>
        </div>
    </div>
</div>
@endsection
