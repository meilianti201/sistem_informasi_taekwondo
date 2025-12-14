@extends('layouts.app')

@section('title', 'Konfigurasi Nominal Iuran')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Konfigurasi Nominal Iuran</h1>
            <p class="text-muted mb-0">Tetapkan besaran iuran per periode sebagai dasar tagihan bulanan.</p>
        </div>
        <a href="{{ route('admin.fees.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah Periode</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-fees">
        <h2 id="tabel-fees" class="visually-hidden">Tabel Konfigurasi Iuran</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="feesTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        const table = $('#feesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.fees.index') }}',
            order: [
                [1, 'desc']
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'period',
                    name: 'period'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'notes',
                    name: 'notes',
                    orderable: false
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                },
            ],
            language: {
                url: '{{ asset('assets/vendor/id.json') }}'
            }
        });
    </script>
@endpush
