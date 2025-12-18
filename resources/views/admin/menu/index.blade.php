@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        {{-- Tombol kanan atas --}}
        <div class="d-flex justify-content-end mb-3 mt-5">
            <a href="{{ route('admin.menus.export', ['format' => 'xlsx']) }}" class="btn btn-secondary me-2">
                Export (.xlsx)
            </a>
            <a href="{{ route('admin.menus.trash') }}" class="btn btn-secondary me-2">
                Data Sampah
            </a>
            <a href="{{ route('admin.menus.create') }}" class="btn btn-success">
                Tambah Data
            </a>
        </div>

        {{-- Judul dan Table --}}
        <h5 class="mt-3">Data Menu</h5>
        <table class="table my-3 table-bordered" id="menuTable">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">ID</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Deskripsi</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data akan diisi oleh DataTables --}}
            </tbody>
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function () {
        $('#menuTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.menus.datatables') }}",

            dom:
                '<"row mb-2"' +
                    '<"col-md-6"l>' +
                    '<"col-md-6 text-end"f>' +
                '>' +
                '<"row"<"col-md-12"tr>>' +
                '<"row mt-2"' +
                    '<"col-md-6"i>' +
                    '<"col-md-6 text-end"p>' +
                '>' ,

            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'id', name: 'id', className: 'text-center' },
                { data: 'image', name: 'image', orderable: false, searchable: false, className: 'text-center' },
                { data: 'name', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'category_name', name: 'category_name' },
                { data: 'price', name: 'price' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],

            language: {
                lengthMenu: "_MENU_ entries per page",
                search: "Search:",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                paginate: {
                    previous: "«",
                    next: "»"
                }
            }
        });
    });
</script>
@endpush
