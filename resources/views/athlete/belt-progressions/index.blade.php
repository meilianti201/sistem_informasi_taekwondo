@extends('layouts.app')

@section('title', 'Riwayat Kenaikan Sabuk')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Riwayat Kenaikan Sabuk</h1>
        <p class="text-muted mb-0">Lihat jejak rekam kenaikan tingkat sabuk Anda.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-riwayat">
        <h2 id="filter-riwayat" class="visually-hidden">Filter Riwayat</h2>
        <form id="filterForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('athlete.belt-progressions.index') }}">
            <div class="col-12 col-md-3">
                <label for="from_date" class="form-label">Dari Tanggal</label>
                <input type="date" name="from_date" id="from_date" class="form-control"
                    value="{{ request('from_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label for="to_date" class="form-label">Sampai Tanggal</label>
                <input type="date" name="to_date" id="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('athlete.belt-progressions.index') }}" class="btn btn-outline-dark"><i
                        class="bi bi-arrow-repeat me-1"></i>Reset</a>
            </div>
        </form>
    </section>

    <section aria-labelledby="tabel-belt-history">
        <h2 id="tabel-belt-history" class="visually-hidden">Tabel Riwayat Kenaikan Sabuk</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="beltHistoryTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Dari Sabuk</th>
                                <th>Ke Sabuk</th>
                                <th>Tanggal Ujian</th>
                                <th>Disetujui Oleh</th>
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
        const table = $('#beltHistoryTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('athlete.belt-progressions.index') }}',
                data: function(d) {
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                }
            },
            order: [
                [3, 'desc']
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'from_belt',
                    name: 'fromBelt.name',
                    orderable: false
                },
                {
                    data: 'to_belt',
                    name: 'toBelt.name',
                    orderable: false
                },
                {
                    data: 'exam_date_fmt',
                    name: 'exam_date'
                },
                {
                    data: 'approved_by_name',
                    name: 'approver.user.name',
                    orderable: false
                },
            ],
            language: {
                url: '{{ asset('assets/vendor/id.json') }}'
            }
        });

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();
        });
    </script>
@endpush
