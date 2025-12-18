@extends('templates.app')

@section('title', 'Menu - RasaNusa')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4">Menu Kami</h1>

    <!-- Filter by Category -->
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-center">
            <form method="GET" action="{{ route('user.menu') }}" class="d-flex gap-3" style="max-width: 400px;">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary" type="submit">Filter</button>
            </form>
        </div>
    </div>

    <!-- Menu Grid -->
    <div class="row">
        @forelse($menus as $menu)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 200px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="No Image">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $menu->name }}</h5>
                    <p class="card-text">{{ Str::limit($menu->description, 100) }}</p>
                    <p class="text-primary fw-bold mt-auto">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    @if($menu->promos->where('status', 'active')->first())
                        <p class="text-success">Promo: {{ $menu->promos->where('status', 'active')->first()->promo_name }}</p>
                    @endif
                    <a href="{{ route('user.menu.detail', $menu->id) }}" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p>Tidak ada menu yang tersedia.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $menus->links() }}
    </div>
</div>
@endsection
