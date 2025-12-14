<div class="btn-group" role="group" aria-label="Aksi">
    <a href="{{ $editUrl }}" class="btn btn-sm btn-outline-success" title="Ubah">
        <i class="bi bi-pencil-square"></i>
        <span class="visually-hidden">Ubah</span>
    </a>
    <button type="button" class="btn btn-sm btn-outline-danger" data-delete data-action="{{ $deleteUrl }}"
        title="Hapus">
        <i class="bi bi-trash"></i>
        <span class="visually-hidden">Hapus</span>
    </button>
    <form method="POST" action="{{ $deleteUrl }}" class="d-none">
        @csrf
        @method('DELETE')
    </form>
</div>
