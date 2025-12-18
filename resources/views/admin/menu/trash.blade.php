@extends('templates.app')

@section('content')
    <div class="container mt-5">
          @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah Menu</h3>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($menuTrash as $key => $menu)
                <tr>
                    <td class="text-center">{{ $menu->id }}</td>
                    <td class="text-center">
                        @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" width="60" height="60" class="img-thumbnail">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->description }}</td>
                    <td>{{ $menu->category ? $menu->category->name : '-' }}</td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="badge bg-secondary">Deleted</span>
                    </td>
                    <td class="text-center d-flex justify-content-center gap-2">
                        <form action="{{route('admin.menus.restore',$menu->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                        </form>
                        <form action="{{ route ('admin.menus.delete_permanent', $menu->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
