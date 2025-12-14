@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Riwayat Pembayaran</h1>
            <p class="text-muted mb-0">Tagihan: {{ $due->athlete->user->name }} — Periode
                {{ sprintf('%02d/%d', $due->month, $due->year) }}</p>
        </div>
        <a href="{{ route('admin.payments.create', ['due' => $due->id]) }}" class="btn btn-success"><i
                class="bi bi-plus-lg me-1"></i>Catat Pembayaran</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-riwayat">
        <h2 id="tabel-riwayat" class="visually-hidden">Tabel Riwayat Pembayaran</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="paymentsTable" class="table table-striped w-100" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nominal</th>
                                <th>Tanggal Bayar</th>
                                <th>Metode</th>
                                <th>Referensi</th>
                                <th>Dicatat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </section>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        const paymentsTable = $('#paymentsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.payments.history', $due) }}',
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
                    data: 'paid_amount',
                    name: 'paid_amount'
                },
                {
                    data: 'paid_at',
                    name: 'paid_at'
                },
                {
                    data: 'method',
                    name: 'method'
                },
                {
                    data: 'reference',
                    name: 'reference'
                },
                {
                    data: 'recorder_name',
                    name: 'recorder.name'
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
