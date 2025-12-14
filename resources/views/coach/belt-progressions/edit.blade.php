@extends('layouts.app')

@section('title', 'Ubah Kenaikan Sabuk')

@section('content')
    <header class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Ubah Kenaikan Sabuk</h1>
            <p class="text-muted mb-0">Perbarui data kenaikan sabuk atlet.</p>
        </div>
        <a href="{{ route('coach.belt-progressions.index') }}" class="btn btn-outline-secondary"><i
                class="bi bi-arrow-left me-1"></i>Kembali</a>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-belt-progression-edit">
        <h2 id="form-belt-progression-edit" class="visually-hidden">Form Ubah Kenaikan Sabuk</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('coach.belt-progressions.update', $progress) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Atlet</label>
                            <input type="text" class="form-control" value="{{ $progress->athlete->user->name }}"
                                disabled>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Dari Sabuk</label>
                            <input type="text" class="form-control" value="{{ $progress->fromBelt?->name ?? '-' }}"
                                disabled>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="to_belt_id" class="form-label">Ke Sabuk <span class="text-danger">*</span></label>
                            <select id="to_belt_id" name="to_belt_id" class="form-select" required>
                                @foreach ($belts as $belt)
                                    <option value="{{ $belt->id }}" @selected(old('to_belt_id', $progress->to_belt_id) == $belt->id)>{{ $belt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="exam_date" class="form-label">Tanggal Ujian</label>
                            <input type="date" id="exam_date" name="exam_date" class="form-control"
                                value="{{ old('exam_date', optional($progress->exam_date)->format('Y-m-d')) }}">
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="1000" placeholder="Opsional">{{ old('notes', $progress->notes) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan
                            Perubahan</button>
                        <a href="{{ route('coach.belt-progressions.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
