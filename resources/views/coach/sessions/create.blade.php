@extends('layouts.app')

@section('title', 'Tambah Jadwal Latihan')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Tambah Jadwal Latihan</h1>
        <p class="text-muted mb-0">Publikasikan jadwal latihan agar atlet mendapatkan informasi tepat waktu.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-buat-jadwal">
        <h2 id="form-buat-jadwal" class="visually-hidden">Formulir Jadwal Latihan</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.sessions.store') }}" class="row g-3">
                    @csrf

                    <div class="col-md-6">
                        <label for="location_id" class="form-label">Lokasi</label>
                        <select id="location_id" name="location_id" class="form-select" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="start_at" class="form-label">Mulai</label>
                        <input type="datetime-local" id="start_at" name="start_at" class="form-control"
                            value="{{ old('start_at') }}" required />
                        @error('start_at')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="end_at" class="form-label">Selesai</label>
                        <input type="datetime-local" id="end_at" name="end_at" class="form-control"
                            value="{{ old('end_at') }}" />
                        @error('end_at')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}"
                            placeholder="Contoh: Latihan Teknik Sabuk Hijau" />
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="{{ route('coach.sessions.index') }}" class="btn btn-outline-dark">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
