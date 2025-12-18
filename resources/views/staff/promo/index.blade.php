@extends('templates.app')
@section('content')
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-tags me-2"></i>Data Promo
                            </h4>
                            <div class="d-flex gap-2" role="group">
                                <a href="{{ route('staff.promo.trash') }}" class="btn btn-secondary ">
                                    <i class="fas fa-trash me-1"></i>Data Sampah
                                </a>
                                <a href="{{ route('staff.promo.export') }}" class="btn btn-primary ">
                                    <i class="fas fa-download me-1"></i>Export (.xlsx)
                                </a>
                                <a href="{{ route('staff.promo.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i>Tambah Data
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (Session::get('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="promoTable">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Nama Promo</th>
                                        <th>Menu</th>
                                        <th class="text-center">Nilai Diskon</th>
                                        <th class="text-center">Tipe Diskon</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#promoTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.promo.datatables') }}",


                dom: '<"row mb-2"' +
                    '<"col-md-6"l>' +
                    '<"col-md-6 text-end"f>' +
                    '>' +
                    '<"row"<"col-md-12"tr>>' +
                    '<"row mt-2"' +
                    '<"col-md-6"i>' +
                    '<"col-md-6 text-end"p>' +
                    '>',

                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'promo_name',
                        name: 'promo_name'
                    },
                    {
                        data: 'menu_name',
                        name: 'menu_name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'discount_value',
                        name: 'discount_value'
                    },
                    {
                        data: 'discount_type',
                        name: 'discount_type'
                    },
                    {
                        data: 'actived_badge',
                        name: 'actived_badge'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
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
