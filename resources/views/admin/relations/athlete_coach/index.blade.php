@extends('layouts.app')

@section('title', 'Tetapkan Relasi Atlet-Pelatih')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Tetapkan Relasi Atlet-Pelatih</h1>
        <p class="text-muted">Atur pelatih yang membimbing masing-masing atlet.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-relasi-atlet-pelatih">
        <h2 id="tabel-relasi-atlet-pelatih" class="visually-hidden">Tabel Relasi Atlet Pelatih</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="relationTable" class="table table-striped w-100">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Pelatih</th>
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
        $('#relationTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.relations.athlete-coach.index') }}',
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
                    data: 'coach',
                    name: 'coach.user.name',
                    defaultContent: '-'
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
