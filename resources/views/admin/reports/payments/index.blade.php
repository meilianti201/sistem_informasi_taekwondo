@extends('layouts.app')

@section('title', 'Laporan Pembayaran Iuran')

@section('content')
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Laporan Pembayaran Iuran</h1>
            <p class="text-muted mb-0">Rekap status pembayaran seluruh atlet berdasarkan periode.</p>
        </div>
        <div class="d-flex gap-2">
            <a id="btnPdf" href="{{ route('admin.reports.payments.pdf', ['year' => $year, 'month' => $month]) }}"
                target="_blank" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-laporan" class="mb-3">
        <h2 id="filter-laporan" class="visually-hidden">Filter Periode Laporan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <form id="filterForm" action="{{ route('admin.reports.payments.index') }}" method="GET" class="row g-3"
                    novalidate>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="year" class="form-label">Tahun</label>
                        <input type="number" min="2000" max="{{ now()->year + 1 }}" id="year" name="year"
                            value="{{ $year }}" class="form-control" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="month" class="form-label">Bulan</label>
                        <select id="month" name="month" class="form-select" required>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected($m == $month)>{{ sprintf('%02d', $m) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-12 col-md-6 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                        <button type="button" id="resetBtn" class="btn btn-outline-dark">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section aria-labelledby="tabel-laporan">
        <h2 id="tabel-laporan" class="visually-hidden">Tabel Rekap Pembayaran</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="reportTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Periode</th>
                                <th>Nominal</th>
                                <th>Terbayar</th>
                                <th>Status</th>
                                <th>Terakhir Bayar</th>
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
        function buildQuery() {
            const y = document.getElementById('year').value;
            const m = document.getElementById('month').value;
            return new URLSearchParams({
                year: y,
                month: m
            }).toString();
        }

        const table = $('#reportTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('admin.reports.payments.index') }}',
                data: function(d) {
                    d.year = document.getElementById('year').value;
                    d.month = document.getElementById('month').value;
                }
            },
            order: [
                [1, 'asc']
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
                    data: 'last_paid_at',
                    name: 'last_paid_at'
                },
            ],
            language: {
                url: '{{ asset('assets/vendor/id.json') }}'
            }
        });

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();
            const pdf = document.getElementById('btnPdf');
            if (pdf) pdf.href = '{{ route('admin.reports.payments.pdf') }}' + '?' + buildQuery();
        });

        document.getElementById('resetBtn').addEventListener('click', function() {
            document.getElementById('year').value = new Date().getFullYear();
            document.getElementById('month').value = (new Date().getMonth() + 1);
            table.ajax.reload();
            const pdf = document.getElementById('btnPdf');
            if (pdf) pdf.href = '{{ route('admin.reports.payments.pdf') }}' + '?' + buildQuery();
        });
    </script>
@endpush
