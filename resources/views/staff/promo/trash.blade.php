@extends('templates.app')

@section('content')
    <div class="container mt-5">
          @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah Promo</h3>
        <table class="table table-bordered">
           <tr>
                <th>No</th>
                <th>Kode Promo</th>
                <th>Discount</th>
                <th>Type</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $key => $promo)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $promo->promo_name }}</td>
                    <td>{{ $promo->discount_value }}</td>
                    <td>{{ $promo->discount_type }}</td>
                    <td class="text-center d-flex justify-content-center gap-2">
                        <form action="{{route('staff.promo.restore',$promo->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success mt-2">Kembalikan</button>
                        </form>
                        <form action="{{ route ('staff.promo.delete_permanent', $promo->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger mt-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
