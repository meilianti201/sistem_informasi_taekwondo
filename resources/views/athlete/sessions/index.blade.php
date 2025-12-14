@extends('layouts.app')

@section('title', 'Jadwal Latihan')

@section('content')
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <div>
            <h1 class="h4 mb-1">Jadwal Latihan</h1>
            <p class="text-muted mb-0">Lihat jadwal latihan Anda secara terpusat.</p>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-jadwal">
        <h2 id="filter-jadwal" class="visually-hidden">Filter Jadwal</h2>
        <form id="filterForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('athlete.sessions.index') }}">
            <div class="col-12 col-md-3">
                <label for="from_date" class="form-label">Dari Tanggal</label>
                <input type="date" name="from_date" id="from_date" class="form-control"
                    value="{{ request('from_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label for="to_date" class="form-label">Sampai Tanggal</label>
                <input type="date" name="to_date" id="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label for="location_id" class="form-label">Lokasi</label>
                <select name="location_id" id="location_id" class="form-select">
                    <option value="">Semua Lokasi</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('athlete.sessions.index') }}" class="btn btn-outline-dark"><i
                        class="bi bi-arrow-repeat me-1"></i>Reset</a>
            </div>
        </form>
    </section>

    <section aria-labelledby="tabel-sessions">
        <h2 id="tabel-sessions" class="visually-hidden">Tabel Jadwal Latihan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="sessionsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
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
        const table = $('#sessionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('athlete.sessions.index') }}',
                data: function(d) {
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.location_id = $('#location_id').val();
                }
            },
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
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'waktu',
                    name: 'start_at'
                },
                {
                    data: 'lokasi',
                    name: 'location.name',
                    orderable: false
                },
            ],
            language: {
                url: '{{ asset('assets/vendor/id.json') }}'
            }
        });

        // Re-draw table on filter submit without full reload
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();
        });
    </script>
@endpush
