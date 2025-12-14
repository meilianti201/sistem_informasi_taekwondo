@extends('layouts.app')

@section('title', 'Riwayat Kehadiran Anak')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Riwayat Kehadiran Anak</h1>
        <p class="text-muted mb-0">Pantau kedisiplinan dan keaktifan anak dalam mengikuti latihan.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-kehadiran-anak">
        <h2 id="filter-kehadiran-anak" class="visually-hidden">Filter Riwayat Kehadiran</h2>
        <form id="filterForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('parent.attendances.index') }}">
            <div class="col-12 col-md-3">
                <label for="athlete_id" class="form-label">Pilih Anak</label>
                <select id="athlete_id" name="athlete_id" class="form-select">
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
            <div class="col-12 col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="hadir" @selected(request('status') === 'hadir')>Hadir</option>
                    <option value="izin" @selected(request('status') === 'izin')>Izin</option>
                    <option value="sakit" @selected(request('status') === 'sakit')>Sakit</option>
                    <option value="absen" @selected(request('status') === 'absen')>Absen</option>
                </select>
            </div>
            <div class="col-12 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('parent.attendances.index') }}" class="btn btn-outline-dark"><i
                        class="bi bi-arrow-repeat me-1"></i>Reset</a>
            </div>
        </form>
    </section>

    <section aria-labelledby="tabel-kehadiran-anak">
        <h2 id="tabel-kehadiran-anak" class="visually-hidden">Tabel Riwayat Kehadiran Anak</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="attendancesTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Judul Sesi</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Keterangan</th>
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
        const table = $('#attendancesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('parent.attendances.index') }}',
                data: function(d) {
                    d.athlete_id = $('#athlete_id').val();
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.status = $('#status').val();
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
                    data: 'judul',
                    name: 'session.title'
                },
                {
                    data: 'tanggal_waktu',
                    name: 'session.start_at'
                },
                {
                    data: 'lokasi',
                    name: 'session.location.name',
                    orderable: false
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'remarks',
                    name: 'remarks',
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
        });
        document.getElementById('athlete_id').addEventListener('change', () => table.ajax.reload());
    </script>
@endpush
