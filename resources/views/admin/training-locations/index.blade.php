@extends('layouts.app')

@section('title', 'Data Lokasi Latihan')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Data Lokasi Latihan</h1>
            <p class="text-muted mb-0">Kelola lokasi latihan untuk penjadwalan sesi latihan.</p>
        </div>
        <a href="{{ route('admin.locations.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah
            Lokasi</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-locations">
        <h2 id="tabel-locations" class="visually-hidden">Tabel Lokasi Latihan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="locationsTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama Lokasi</th>
                                <th>Alamat</th>
                                <th>Kota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>

    @include('components.delete-modal')
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/datatables.min.js') }}"></script>
    <script>
        const table = $('#locationsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.locations.index') }}',
            order: [
                [1, 'asc']
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'address',
                    name: 'address',
                    orderable: false
                },
                {
                    data: 'city',
                    name: 'city'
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

        (function() {
            const modalEl = document.getElementById('confirmDeleteModal');
            if (modalEl) {
                modalEl.addEventListener('hidden.bs.modal', () => {
                    const form = modalEl.querySelector('form');
                    if (form) form.action = '';
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('padding-right');
                });
            }
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('[data-delete]');
                if (btn) {
                    const action = btn.getAttribute('data-action');
                    const form = modalEl.querySelector('form');
                    if (form) form.action = action;
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                }
            });
        })();
    </script>
@endpush
