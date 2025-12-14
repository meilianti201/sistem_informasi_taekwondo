@extends('layouts.app')

@section('title', 'Tautkan Akun Orang Tua ke Atlet')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Tautkan Akun Orang Tua ke Atlet</h1>
        <p class="text-muted">Hubungkan akun orang tua ke atlet terkait.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-tautan-orangtua-atlet">
        <h2 id="tabel-tautan-orangtua-atlet" class="visually-hidden">Tabel Tautan Orang Tua ke Atlet</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="linkTable" class="table table-striped w-100">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Atlet</th>
                                <th>Orang Tua</th>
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
        $('#linkTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.relations.parent-athlete.index') }}',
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
                    data: 'parents',
                    name: 'parents',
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
