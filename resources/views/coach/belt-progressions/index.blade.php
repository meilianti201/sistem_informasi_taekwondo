@extends('layouts.app')

@section('title', 'Input Kenaikan Sabuk')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Input Kenaikan Sabuk</h1>
            <p class="text-muted mb-0">Kelola data kenaikan sabuk atlet yang Anda bimbing.</p>
        </div>
        <a href="{{ route('coach.belt-progressions.create') }}" class="btn btn-success"><i
                class="bi bi-plus-lg me-1"></i>Tambah Data</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-belt-progressions">
        <h2 id="tabel-belt-progressions" class="visually-hidden">Tabel Kenaikan Sabuk</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="beltProgressionsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Dari Sabuk</th>
                                <th>Ke Sabuk</th>
                                <th>Tanggal Ujian</th>
                                <th>Disetujui Oleh</th>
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
        const table = $('#beltProgressionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('coach.belt-progressions.index') }}',
            order: [
                [4, 'desc']
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'athlete_name',
                    name: 'athlete.user.name'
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
