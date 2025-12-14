@extends('layouts.app')

@section('title', 'Laporan Perkembangan Atlet')

@section('content')
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Laporan Perkembangan Atlet</h1>
            <p class="text-muted mb-0">Lihat ringkasan prestasi dan riwayat kenaikan sabuk untuk evaluasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a id="btnPdf" href="{{ route('admin.reports.athlete-progress.pdf') }}" target="_blank"
                class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Cetak</a>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-laporan" class="mb-3">
        <h2 id="filter-laporan" class="visually-hidden">Filter Laporan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <form id="filterForm" action="{{ route('admin.reports.athlete-progress.index') }}" method="GET"
                    class="row g-3" novalidate>
                    <div class="col-12 col-md-4">
                        <label for="athlete_id" class="form-label">Atlet</label>
                        <select id="athlete_id" name="athlete_id" class="form-select">
                            <option value="">Semua Atlet</option>
                            @foreach ($athletes as $a)
                                <option value="{{ $a->id }}" @selected($athleteId == $a->id)>{{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="start_date" class="form-label">Mulai</label>
                        <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                            class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="end_date" class="form-label">Selesai</label>
                        <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                            class="form-control">
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success">Tampilkan</button>
                        <button type="button" id="resetBtn" class="btn btn-outline-dark">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section aria-labelledby="tabel-laporan">
        <h2 id="tabel-laporan" class="visually-hidden">Tabel Ringkasan Perkembangan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="reportTable" class="table table-striped w-100">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Sabuk Saat Ini</th>
                                <th>Jumlah Prestasi</th>
                                <th>Prestasi Terakhir</th>
                                <th>Jumlah Kenaikan Sabuk</th>
                                <th>Ujian Sabuk Terakhir</th>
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
        function buildQuery() {
            const a = document.getElementById('athlete_id').value;
            const s = document.getElementById('start_date').value;
            const e = document.getElementById('end_date').value;
            const params = new URLSearchParams();
            if (a) params.set('athlete_id', a);
            if (s) params.set('start_date', s);
            if (e) params.set('end_date', e);
            return params.toString();
        }

        const table = $('#reportTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('admin.reports.athlete-progress.index') }}',
                data: function(d) {
                    d.athlete_id = document.getElementById('athlete_id').value;
                    d.start_date = document.getElementById('start_date').value;
                    d.end_date = document.getElementById('end_date').value;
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
                    name: 'user.name'
                },
                {
                    data: 'current_belt',
                    name: 'belt.name'
                },
                {
                    data: 'achievements_count',
                    name: 'achievements_count',
                    searchable: false
                },
                {
                    data: 'last_achievement_at',
                    name: 'last_achievement_at',
                    searchable: false
                },
                {
                    data: 'promotions_count',
                    name: 'promotions_count',
                    searchable: false
                },
                {
                    data: 'last_belt_exam_at',
                    name: 'last_belt_exam_at',
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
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
            if (pdf) pdf.href = '{{ route('admin.reports.athlete-progress.pdf') }}' + (buildQuery() ? ('?' +
                buildQuery()) : '');
        });

        document.getElementById('resetBtn').addEventListener('click', function() {
            document.getElementById('athlete_id').value = '';
            document.getElementById('start_date').value = '';
            document.getElementById('end_date').value = '';
            table.ajax.reload();
            const pdf = document.getElementById('btnPdf');
            if (pdf) pdf.href = '{{ route('admin.reports.athlete-progress.pdf') }}';
        });
    </script>
@endpush
