@extends('templates.app')
@section('content')
<div class="mt-5 w-75 d-block m-auto">
    @if (Session::get('failed'))
    <div class="alert alert-danger">{{Session::get('failed')}}</div>
    @endif

<nav data-mdb-navbar-init class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.category.index')}}">Category</a></li>
        <li class="breadcrumb-item"><a href="{{route('admin.category.index')}}">Data</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="">Edit</a></li>
      </ol>
    </nav>
  </div>
</nav>
</div>

<div class="card w-75 mx-auto my-3 p-4">
    <h5 class="text-center my-3"> Edit Data Category</h5>
    <form action="{{route('admin.category.update',$category->id)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Category</label>
            <input type="text" class="form-control @error('name')is-invalid
            @enderror" id="name" name="name" value="{{$category->name}}">
            @error('name')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control @error('status')is-invalid
            @enderror" id="status" name="status">
                <option value="active" {{ $category->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $category->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
            <small class="text-danger">{{$message}}</small>
            @enderror
        </div>
            <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
