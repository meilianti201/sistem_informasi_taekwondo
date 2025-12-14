@extends('layouts.app')

@section('title', 'Tambah Kenaikan Sabuk')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Tambah Kenaikan Sabuk</h1>
            <p class="text-muted mb-0">Catat hasil ujian sabuk untuk atlet Anda.</p>
        </div>
        <a href="{{ route('coach.belt-progressions.index') }}" class="btn btn-outline-secondary"><i
                class="bi bi-arrow-left me-1"></i>Kembali</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-belt-progression">
        <h2 id="form-belt-progression" class="visually-hidden">Form Kenaikan Sabuk</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('coach.belt-progressions.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="athlete_id" class="form-label">Atlet <span class="text-danger">*</span></label>
                            <select id="athlete_id" name="athlete_id" class="form-select" required>
                                <option value="">-- Pilih Atlet --</option>
                                @foreach ($athletes as $ath)
                                    <option value="{{ $ath->id }}" @selected(old('athlete_id') == $ath->id)>
                                        {{ $ath->user->name }}
                                        @if ($ath->belt)
                                            ({{ $ath->belt->name }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="to_belt_id" class="form-label">Ke Sabuk <span class="text-danger">*</span></label>
                            <select id="to_belt_id" name="to_belt_id" class="form-select" required>
                                <option value="">-- Pilih Sabuk Tujuan --</option>
                                @foreach ($belts as $belt)
                                    <option value="{{ $belt->id }}" @selected(old('to_belt_id') == $belt->id)>{{ $belt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="exam_date" class="form-label">Tanggal Ujian</label>
                            <input type="date" id="exam_date" name="exam_date" class="form-control"
                                value="{{ old('exam_date') }}">
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="1000" placeholder="Opsional">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="{{ route('coach.belt-progressions.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
