@extends('layouts.app')

@section('title', 'Riwayat Prestasi')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Riwayat Prestasi</h1>
        <p class="text-muted mb-0">Atlet dapat melihat daftar prestasi dan pencapaian yang telah tercatat.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="filter-prestasi">
        <h2 id="filter-prestasi" class="visually-hidden">Filter Riwayat Prestasi</h2>
        <form id="filterForm" class="row gy-2 gx-2 mb-3" method="GET" action="{{ route('athlete.achievements.index') }}">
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
                <label for="medal" class="form-label">Medali</label>
                <select id="medal" name="medal" class="form-select">
                    <option value="">Semua</option>
                    <option value="emas" @selected(request('medal') === 'emas')>Emas</option>
                    <option value="perak" @selected(request('medal') === 'perak')>Perak</option>
                    <option value="perunggu" @selected(request('medal') === 'perunggu')>Perunggu</option>
                    <option value="partisipasi" @selected(request('medal') === 'partisipasi')>Partisipasi</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('athlete.achievements.index') }}" class="btn btn-outline-dark"><i
                        class="bi bi-arrow-repeat me-1"></i>Reset</a>
            </div>
        </form>
    </section>

    <section aria-labelledby="tabel-prestasi">
        <h2 id="tabel-prestasi" class="visually-hidden">Tabel Riwayat Prestasi</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="achievementsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Medali</th>
                                <th>Catatan</th>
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
        const table = $('#achievementsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('athlete.achievements.index') }}',
                data: function(d) {
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.medal = $('#medal').val();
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
                    data: 'event_name',
                    name: 'event_name'
                },
                {
                    data: 'event_date_fmt',
                    name: 'event_date'
                },
                {
                    data: 'category',
                    name: 'category'
                },
                {
                    data: 'medal',
                    name: 'medal'
                },
                {
                    data: 'notes',
                    name: 'notes',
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
    </script>
@endpush
