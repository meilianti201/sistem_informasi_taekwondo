@extends('layouts.app')

@section('title', 'Ubah Tingkatan Sabuk')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Ubah Sabuk</h1>
    </header>
    @include('components.alerts')

    <section aria-labelledby="form-ubah-belt">
        <h2 id="form-ubah-belt" class="visually-hidden">Form Ubah Tingkatan Sabuk</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.belts.update', $belt) }}" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label">Nama Tingkatan</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name', $belt->name) }}" required maxlength="100"
                                aria-describedby="nameHelp">
                            <div id="nameHelp" class="form-text">Contoh: Putih, Kuning, Hijau, ...</div>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="level_order" class="form-label">Urutan</label>
                            <input type="number" class="form-control @error('level_order') is-invalid @enderror"
                                id="level_order" name="level_order" value="{{ old('level_order', $belt->level_order) }}"
                                required min="1" max="255">
                            @error('level_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.belts.index') }}" class="btn btn-outline-dark"><i
                                class="bi bi-arrow-left me-1"></i>Kembali</a>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save2 me-1"></i>Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
