@extends('layouts.app')

@section('title', 'Tautkan Orang Tua ke Atlet')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Tautkan Orang Tua ke: {{ $athlete->user->name }}</h1>
    </header>
    <section>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                @include('components.alerts')
                <form action="{{ route('admin.relations.parent-athlete.update', $athlete) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="parent_id" class="form-label">Pilih Orang Tua</label>
                            <select id="parent_id" name="parent_id"
                                class="form-select @error('parent_id') is-invalid @enderror" required>
                                <option value="">Pilih Orang Tua</option>
                                @foreach ($parents as $p)
                                    <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="relation" class="form-label">Hubungan</label>
                            <select id="relation" name="relation"
                                class="form-select @error('relation') is-invalid @enderror">
                                <option value="">Tidak ditentukan</option>
                                <option value="ayah">Ayah</option>
                                <option value="ibu">Ibu</option>
                                <option value="wali">Wali</option>
                            </select>
                            @error('relation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.relations.parent-athlete.index') }}" class="btn btn-outline-dark">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
