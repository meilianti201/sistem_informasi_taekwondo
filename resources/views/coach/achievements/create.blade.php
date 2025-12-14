@extends('layouts.app')

@section('title', 'Tambah Prestasi Atlet')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Tambah Prestasi Atlet</h1>
        <p class="text-muted mb-0">Catat prestasi baru yang diraih atlet yang Anda bimbing.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-prestasi-baru">
        <h2 id="form-prestasi-baru" class="visually-hidden">Formulir Prestasi</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.achievements.store') }}" class="row g-3">
                    @csrf

                    <div class="col-md-6">
                        <label for="athlete_id" class="form-label">Atlet</label>
                        <select id="athlete_id" name="athlete_id" class="form-select" required>
                            <option value="">-- Pilih Atlet --</option>
                            @foreach ($athletes as $a)
                                <option value="{{ $a->id }}" @selected(old('athlete_id') == $a->id)>{{ $a->user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('athlete_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="event_name" class="form-label">Nama Kejuaraan</label>
                        <input type="text" id="event_name" name="event_name" class="form-control"
                            value="{{ old('event_name') }}" required />
                        @error('event_name')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="event_date" class="form-label">Tanggal</label>
                        <input type="date" id="event_date" name="event_date" class="form-control"
                            value="{{ old('event_date') }}" required />
                        @error('event_date')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="medal" class="form-label">Medali</label>
                        <select id="medal" name="medal" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach (['emas' => 'Emas', 'perak' => 'Perak', 'perunggu' => 'Perunggu', 'partisipasi' => 'Partisipasi'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('medal') === $val)>{{ $label }}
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
                            value="{{ old('category') }}" placeholder="Contoh: Kyorugi, Poomsae" />
                        @error('category')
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
                        <a href="{{ route('coach.achievements.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
