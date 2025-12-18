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
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{route('admin.menus.index')}}">Menu</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
      </ol>
    </nav>
  </div>
</nav>
</div>

<div class="card w-75 mx-auto my-3 p-4">
    <h5 class="text-center my-3"> Edit Data Menu</h5>
    <form action="{{route('admin.menus.update',$menu->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Menu</label>
            <input type="text" class="form-control @error('name')is-invalid
            @enderror" id="name" name="name" value="{{$menu->name}}">
            @error('name')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea type="text" class="form-control @error('description')is-invalid
            @enderror" id="description" name="description" cols="30" rows="5">{{$menu->description}}</textarea>
            @error('description')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" class="form-control @error('price')is-invalid
            @enderror" id="price" name="price" value="{{$menu->price}}">
            @error('price')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Gambar</label>
            <input type="file" class="form-control @error('image')is-invalid
            @enderror" id="image" name="image">
            @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" width="120" class="d-block my-2">
            @endif
            @error('image')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                <option value="active" {{ $menu->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $menu->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
            <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
