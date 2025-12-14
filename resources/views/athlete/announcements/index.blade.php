@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <div>
            <h1 class="h4 mb-1">Pengumuman</h1>
            <p class="text-muted mb-0">Pantau pengumuman dari pelatih Anda.</p>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-pengumuman">
        <h2 id="tabel-pengumuman" class="visually-hidden">Tabel Pengumuman</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="announcementsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Isi Singkat</th>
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
        const table = $('#announcementsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('athlete.announcements.index') }}',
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
                    data: 'tanggal',
                    name: 'published_at'
                },
                {
                    data: 'isi',
                    name: 'content',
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
