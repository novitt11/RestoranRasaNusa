@extends('templates.app')

@section('content')
    {{-- ALERT --}}
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (Session::get('logout'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ Session::get('logout') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HERO SECTION --}}
    <section class="position-relative">

        {{-- Carousel --}}
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

            {{-- Indicators --}}
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"
                    aria-current="true"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>

            {{-- Carousel Images --}}
            <div class="carousel-inner" style="height: 650px;">

                <div class="carousel-item active">
                    <img src="{{ asset('storage/image/gemini_1.png') }}" class="d-block w-100 h-100"
                        style="object-fit: cover;">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('storage/image/gemini_2.png') }}" class="d-block w-100 h-100"
                        style="object-fit: cover;">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('storage/image/gemini_3.png') }}" class="d-block w-100 h-100"
                        style="object-fit: cover;">
                </div>

            </div>

            {{-- Controls --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        {{-- Overlay Gelap --}}
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); z-index:1;">
        </div>

        {{-- Hero Content (CENTER) --}}
        <div class="position-absolute top-50 start-50 translate-middle text-center text-white"
            style="z-index:2; max-width: 700px;">

            <h1 class="display-4 fw-bold mb-3">
                Selamat Datang di <span class="text-warning">RasaNusa</span>
            </h1>

            <p class="lead mb-4">
                Nikmati hidangan khas Nusantara dengan cita rasa autentik,
                suasana nyaman, dan pelayanan terbaik untuk Anda.
            </p>

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('user.menu') }}" class="btn btn-warning btn-lg fw-bold shadow">
                    <i class="fas fa-utensils me-2"></i>Lihat Menu
                </a>

                <a href="{{ route('user.reservation') }}" class="btn btn-outline-light btn-lg fw-bold shadow">
                    <i class="fas fa-calendar-check me-2"></i>Reservasi Meja
                </a>
            </div>
        </div>

    </section>


    {{-- MENU UNGGULAN --}}
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Menu Unggulan</h2>

            <div class="row">
                @forelse($featuredMenus as $menu)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border-0">

                            {{-- Image --}}
                            <div
                                style="
                        height: 400px;
                        background-image: url('{{ $menu->image ? asset('storage/' . $menu->image) : asset('storage/image/gemini_2.png') }}');
                        background-size: cover;
                        background-position: center;
                    ">
                            </div>

                            {{-- Body --}}
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold">{{ $menu->name }}</h5>
                                <p class="text-muted small">
                                    {{ Str::limit($menu->description, 100) }}
                                </p>

                                <div class="mt-auto">
                                    <p class="fw-bold text-primary fs-5 mb-3">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </p>
                                    <a href="{{ route('user.menu.detail', $menu->id) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-shopping-cart me-2"></i>Pesan Sekarang
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Tidak ada menu unggulan saat ini.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-3">Tentang RasaNusa</h2>
                    <p class="text-muted">
                        RasaNusa adalah restoran yang menyajikan hidangan khas Indonesia
                        dengan bahan berkualitas dan pelayanan terbaik.
                    </p>

                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Bahan segar</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Masakan autentik</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pelayanan prima</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reservasi meja</li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <img src="{{ asset('storage/image/gemini_1.png') }}" class="img-fluid rounded shadow"
                        alt="Tentang RasaNusa">
                </div>

            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="text-white py-4" style="background: linear-gradient(135deg, #422402 0%, #87552a 100%);">
        <div class="container">
            <div class="row">

                <p class="text-center">© 2024 RasaNusa Restaurant</p>

            </div>
        </div>
    </footer>
@endsection
