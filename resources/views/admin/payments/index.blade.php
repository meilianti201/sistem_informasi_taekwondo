@extends('layouts.app')

@section('title', 'Pencatatan & Verifikasi Pembayaran')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Pencatatan & Verifikasi Pembayaran</h1>
            <p class="text-muted mb-0">Kelola pembayaran iuran bulanan atlet.</p>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-tagihan">
        <h2 id="tabel-tagihan" class="visually-hidden">Daftar Tagihan Atlet</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="duesTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Terbayar</th>
                                <th>Status</th>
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
        const duesTable = $('#duesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.payments.index') }}',
            order: [
                [2, 'desc']
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'athlete',
                    name: 'athlete.user.name'
                },
                {
                    data: 'period',
                    name: 'month'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'total_paid',
                    name: 'total_paid'
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false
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
