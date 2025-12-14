@extends('layouts.app')

@section('title', 'Riwayat Kenaikan Sabuk Anak')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Riwayat Kenaikan Sabuk Anak</h1>
        <p class="text-muted mb-0">Pantau progres kenaikan sabuk anak Anda.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-riwayat-sabuk-anak">
        <h2 id="filter-riwayat-sabuk-anak" class="visually-hidden">Filter Riwayat</h2>
        <form id="filterForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('parent.belt-progressions.index') }}">
            <div class="col-12 col-md-3">
                <label for="athlete_id" class="form-label">Pilih Anak</label>
                <select name="athlete_id" id="athlete_id" class="form-select">
                    @foreach ($children as $c)
                        <option value="{{ $c->id }}" @selected(optional($selectedChild)->id === $c->id)>{{ $c->user?->name }}</option>
                    @endforeach
                </select>
            </div>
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
                <a href="{{ route('parent.belt-progressions.index') }}" class="btn btn-outline-dark"><i
                        class="bi bi-arrow-repeat me-1"></i>Reset</a>
            </div>
        </form>
    </section>

    <section aria-labelledby="tabel-belt-history-anak">
        <h2 id="tabel-belt-history-anak" class="visually-hidden">Tabel Riwayat Kenaikan Sabuk Anak</h2>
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
                url: '{{ route('parent.belt-progressions.index') }}',
                data: function(d) {
                    d.athlete_id = $('#athlete_id').val();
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
        document.getElementById('athlete_id').addEventListener('change', () => table.ajax.reload());
    </script>
@endpush
