@extends('layouts.app')

@section('title', 'Ubah Periode Iuran')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Ubah Periode Iuran</h1>
    </header>
    <section>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                @include('components.alerts')
                <form action="{{ route('admin.fees.update', $fee) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="amount" class="form-label">Nominal Iuran (Rp)</label>
                            <input type="number" min="0" step="1" id="amount" name="amount"
                                class="form-control @error('amount') is-invalid @enderror"
                                value="{{ old('amount', $fee->amount) }}" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="effective_from" class="form-label">Mulai Berlaku</label>
                            <input type="date" id="effective_from" name="effective_from"
                                class="form-control @error('effective_from') is-invalid @enderror"
                                value="{{ old('effective_from', optional($fee->effective_from)->format('Y-m-d')) }}"
                                required>
                            @error('effective_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="effective_to" class="form-label">Akhir Berlaku (Opsional)</label>
                            <input type="date" id="effective_to" name="effective_to"
                                class="form-control @error('effective_to') is-invalid @enderror"
                                value="{{ old('effective_to', optional($fee->effective_to)->format('Y-m-d')) }}">
                            @error('effective_to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea id="notes" name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $fee->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.fees.index') }}" class="btn btn-outline-dark">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
