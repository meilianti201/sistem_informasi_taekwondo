<div class="btn-group" role="group" aria-label="Aksi">
    <a href="{{ $editUrl }}" class="btn btn-sm btn-outline-success" title="Ubah"><i
            class="bi bi-pencil-square"></i></a>
    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
        data-delete="delete-user-{{ $u->id }}" data-action="{{ $deleteUrl }}" data-bs-toggle="modal"
        data-bs-target="#confirmDeleteModal">
        <i class="bi bi-trash"></i>
    </button>
    @if ($u->role === 'atlet' && $u->athlete)
        <form action="{{ $toggleStatusUrl }}" method="POST" class="d-inline">
            @csrf
            <button type="submit"
                class="btn btn-sm {{ $u->athlete->is_active ? 'btn-outline-success' : 'btn-outline-dark' }}"
                title="{{ $u->athlete->is_active ? 'Nonaktifkan Atlet' : 'Aktifkan Atlet' }}">
                <i class="bi {{ $u->athlete->is_active ? 'bi-check-circle-fill' : 'bi-check-circle' }}"></i>
            </button>
        </form>
    @endif
</div>

<form id="delete-user-{{ $u->id }}" action="{{ $deleteUrl }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
