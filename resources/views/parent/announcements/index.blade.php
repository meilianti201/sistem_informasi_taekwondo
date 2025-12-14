@extends('layouts.app')

@section('title', 'Pengumuman Anak')

@section('content')
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <div>
            <h1 class="h4 mb-1">Pengumuman Anak</h1>
            <p class="text-muted mb-0">Pantau pengumuman dari pelatih anak Anda.</p>
        </div>
    </header>

    @include('components.alerts')

    <section aria-labelledby="pilih-anak">
        <h2 id="pilih-anak" class="visually-hidden">Pilih Anak</h2>
        <div class="card shadow-sm border-success mb-3">
            <div class="card-body">
                <form id="selectChildForm" class="row gy-2 gx-2" method="GET"
                    action="{{ route('parent.announcements.index') }}">
                    <div class="col-12 col-md-4">
                        <label for="athlete_id" class="form-label">Pilih Anak</label>
                        <select id="athlete_id" name="athlete_id" class="form-select">
                            @foreach ($children as $c)
                                <option value="{{ $c->id }}">{{ $c->user?->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section aria-labelledby="tabel-pengumuman-anak">
        <h2 id="tabel-pengumuman-anak" class="visually-hidden">Tabel Pengumuman Anak</h2>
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
                url: '{{ route('parent.announcements.index') }}',
                data: function(d) {
                    d.athlete_id = $('#athlete_id').val();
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

        document.getElementById('athlete_id').addEventListener('change', () => table.ajax.reload());
    </script>
@endpush
