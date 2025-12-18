@extends('templates.app')
@section('content')
<div class="container mt-3">
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" arial-label="Close"></button>
        </div>
    @endif
        <div class="d-flex justify-content-end">

                <a href="{{ route('admin.category.export.excel') }}" class="btn btn-secondary me-2">
                    Export (.xlsx)
                </a>

                <a href="{{ route('admin.category.trash') }}" class="btn btn-success me-2">Data Sampah</a>
                <a href="{{ route('admin.category.create') }}" class="btn btn-success me-2">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Category</h5>
        <table class="table my-3 table-bordered" id="categoriesTable">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function () {
        $('#categoriesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.category.datatables') }}",

            // 🔹 DOM SAMA PERSIS SEPERTI SEBELUMNYA
            dom:
                '<"row mb-2"' +
                    '<"col-md-6"l>' +
                    '<"col-md-6 text-end"f>' +
                '>' +
                '<"row"<"col-md-12"tr>>' +
                '<"row mt-2"' +
                    '<"col-md-6"i>' +
                    '<"col-md-6 text-end"p>' +
                '>',

            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'text-center'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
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
