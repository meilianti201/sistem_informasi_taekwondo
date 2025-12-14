@extends('layouts.app')

@section('title', 'Ubah Jadwal Latihan')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Ubah Jadwal Latihan</h1>
        <p class="text-muted mb-0">Perbarui informasi jadwal latihan.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-ubah-jadwal">
        <h2 id="form-ubah-jadwal" class="visually-hidden">Formulir Ubah Jadwal</h2>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.sessions.update', $session) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label for="location_id" class="form-label">Lokasi</label>
                        <select id="location_id" name="location_id" class="form-select" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id', $session->location_id) == $loc->id)>{{ $loc->name }}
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
                            value="{{ old('start_at', optional($session->start_at)->format('Y-m-d\TH:i')) }}" required />
                        @error('start_at')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="end_at" class="form-label">Selesai</label>
                        <input type="datetime-local" id="end_at" name="end_at" class="form-control"
                            value="{{ old('end_at', optional($session->end_at)->format('Y-m-d\TH:i')) }}" />
                        @error('end_at')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" id="title" name="title" class="form-control"
                            value="{{ old('title', $session->title) }}" />
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $session->notes) }}</textarea>
                        @error('notes')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan
                            Perubahan</button>
                        <a href="{{ route('coach.sessions.index') }}" class="btn btn-outline-dark">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
