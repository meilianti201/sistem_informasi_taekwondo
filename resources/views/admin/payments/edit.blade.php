@extends('layouts.app')

@section('title', 'Ubah Pembayaran')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Ubah Pembayaran</h1>
        <p class="text-muted mb-0">Tagihan: {{ $due->athlete->user->name }} — Periode
            {{ sprintf('%02d/%d', $due->month, $due->year) }}</p>
    </header>

    <section>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                @include('components.alerts')
                <form action="{{ route('admin.payments.update', [$due, $payment]) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="paid_amount" class="form-label">Nominal Pembayaran (Rp)</label>
                            <input type="number" min="1" step="1" id="paid_amount" name="paid_amount"
                                class="form-control @error('paid_amount') is-invalid @enderror"
                                value="{{ old('paid_amount', $payment->paid_amount) }}" required>
                            @error('paid_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="paid_at" class="form-label">Tanggal & Waktu Bayar</label>
                            <input type="datetime-local" id="paid_at" name="paid_at"
                                class="form-control @error('paid_at') is-invalid @enderror"
                                value="{{ old('paid_at', optional($payment->paid_at)->format('Y-m-d\TH:i')) }}" required>
                            @error('paid_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="method" class="form-label">Metode (Opsional)</label>
                            <input type="text" id="method" name="method"
                                class="form-control @error('method') is-invalid @enderror" maxlength="100"
                                value="{{ old('method', $payment->method) }}">
                            @error('method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="reference" class="form-label">Referensi/No. Transaksi (Opsional)</label>
                            <input type="text" id="reference" name="reference"
                                class="form-control @error('reference') is-invalid @enderror" maxlength="150"
                                value="{{ old('reference', $payment->reference) }}">
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.payments.history', $due) }}" class="btn btn-outline-dark">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
