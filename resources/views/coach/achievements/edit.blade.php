@extends('layouts.app')

@section('title', 'Ubah Prestasi Atlet')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Ubah Prestasi Atlet</h1>
        <p class="text-muted mb-0">Perbarui informasi prestasi atlet.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-ubah-prestasi">
        <h2 id="form-ubah-prestasi" class="visually-hidden">Formulir Ubah Prestasi</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.achievements.update', $achievement) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label class="form-label">Atlet</label>
                        <input type="text" class="form-control" value="{{ $achievement->athlete->user->name }}" disabled
                            aria-disabled="true" />
                    </div>

                    <div class="col-md-6">
                        <label for="event_name" class="form-label">Nama Kejuaraan</label>
                        <input type="text" id="event_name" name="event_name" class="form-control"
                            value="{{ old('event_name', $achievement->event_name) }}" required />
                        @error('event_name')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="event_date" class="form-label">Tanggal</label>
                        <input type="date" id="event_date" name="event_date" class="form-control"
                            value="{{ old('event_date', optional($achievement->event_date)->format('Y-m-d')) }}" required />
                        @error('event_date')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="medal" class="form-label">Medali</label>
                        <select id="medal" name="medal" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach (['emas' => 'Emas', 'perak' => 'Perak', 'perunggu' => 'Perunggu', 'partisipasi' => 'Partisipasi'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('medal', $achievement->medal) === $val)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('medal')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" id="category" name="category" class="form-control"
                            value="{{ old('category', $achievement->category) }}" />
                        @error('category')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $achievement->notes) }}</textarea>
                        @error('notes')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="{{ route('coach.achievements.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
