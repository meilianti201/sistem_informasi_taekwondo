@extends('layouts.app')

@section('title', 'Kelola Akun Pengguna')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Kelola Akun Pengguna</h1>
            <p class="text-muted mb-0">Buat, ubah, dan hapus akun untuk semua peran.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah
            Pengguna</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="tabel-pengguna">
        <h2 id="tabel-pengguna" class="visually-hidden">Tabel Pengguna</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="usersTable" class="table table-striped w-100" style="width:100%">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Status</th>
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
        const table = $('#usersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.users.index') }}',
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
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'role',
                    name: 'role',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'status',
                    name: 'status',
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
