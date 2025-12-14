@extends('layouts.app')

@section('title', 'Prestasi Atlet')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Prestasi Atlet</h1>
            <p class="text-muted mb-0">Kelola data prestasi atlet yang Anda bimbing.</p>
        </div>
        <a href="{{ route('coach.achievements.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah
            Data</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-achievements">
        <h2 id="tabel-achievements" class="visually-hidden">Tabel Prestasi Atlet</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="achievementsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Nama Kejuaraan</th>
                                <th>Tanggal</th>
                                <th>Medali</th>
                                <th>Kategori</th>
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
        const table = $('#achievementsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('coach.achievements.index') }}',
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
                    data: 'athlete_name',
                    name: 'athlete.user.name'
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
                    data: 'medal_fmt',
                    name: 'medal',
                    orderable: false
                },
                {
                    data: 'category',
                    name: 'category',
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
