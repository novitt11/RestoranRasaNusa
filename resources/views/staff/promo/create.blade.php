@extends('templates.app')
@section('content')
<div class="mt-5 w-75 d-block m-auto">
    @if (Session::get('failed'))
    <div class="alert alert-danger"{{Session::get('failed')}}></div>
    @endif

<nav data-mdb-navbar-init class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('staff.promo.index')}}">Promo</a></li>
        <li class="breadcrumb-item"><a href="{{route('staff.promo.index')}}">Data</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="">Tambah</a></li>
      </ol>
    </nav>
  </div>
</nav>
</div>

<div class="card w-75 mx-auto my-3 p-4">
    <h5 class="text-center my-3"> Buat Data Promo</h5>
    <form action="{{route('staff.promo.store')}}" method="POST">
        @csrf
        {{-- Menu --}}
        <div class="mb-3">
            <label for="menu_id" class="form-label">Menu</label>
            <select class="form-select @error('menu_id') is-invalid @enderror" id="menu_id" name="menu_id">
                <option value="">Pilih Menu</option>
                @foreach($menus as $menu)
                    <option value="{{ $menu->id }}" {{ old('menu_id') == $menu->id ? 'selected' : '' }}>{{ $menu->name }}</option>
                @endforeach
            </select>
            @error('menu_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Promo Name --}}
        <div class="mb-3">
            <label for="promo_name" class="form-label">Nama Promo</label>
            <input type="text"
                   class="form-control @error('promo_name') is-invalid @enderror"
                   id="promo_name"
                   name="promo_name"
                   value="{{ old('promo_name') }}">
            @error('promo_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Discount Type --}}
        <div class="mb-3">
            <label for="discount_type" class="form-label">Tipe Diskon</label>
            <select class="form-select @error('discount_type') is-invalid @enderror" id="discount_type" name="discount_type">
                <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                <option value="nominal" {{ old('discount_type') == 'nominal' ? 'selected' : '' }}>Nominal Tetap</option>
            </select>
            @error('discount_type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Discount Value --}}
        <div class="mb-3">
            <label for="discount_value" class="form-label">Nilai Diskon</label>
            <input type="number"
                   class="form-control @error('discount_value') is-invalid @enderror"
                   id="discount_value"
                   name="discount_value"
                   value="{{ old('discount_value') }}"
                   min="0"
                   step="0.01">
            @error('discount_value')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
            <button type="submit" class="btn btn-primary">Buat</button>
    </form>
</div>
@endsection
