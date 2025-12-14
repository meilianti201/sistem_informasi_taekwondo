@extends('layouts.app')

@section('title', 'Kelola Kehadiran Atlet')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Kelola Kehadiran Atlet</h1>
            <p class="text-muted mb-0">Pilih sesi latihan untuk mencatat kehadiran atlet yang Anda bimbing.</p>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-attendance-sessions">
        <h2 id="tabel-attendance-sessions" class="visually-hidden">Daftar Sesi Latihan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="attendanceSessionsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
                                <th>Progress</th>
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
        const table = $('#attendanceSessionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('coach.attendances.index') }}',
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
                {
                    data: 'progres',
                    name: 'attendances_count',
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
