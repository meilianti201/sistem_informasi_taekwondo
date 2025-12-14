@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <header class="mb-4">
        <h1 class="h3">Dashboard Admin</h1>
        <p class="text-muted">Ringkasan kondisi Akademi pada {{ $dues['bulan'] ?? now()->translatedFormat('F Y') }}.</p>
    </header>

    <section aria-labelledby="statistik-utama">
        <h2 id="statistik-utama" class="visually-hidden">Statistik Utama</h2>
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Pelatih</div>
                            <div class="display-6">{{ $stats['pelatih'] ?? 0 }}</div>
                        </div>
                        <i class="bi bi-person-badge display-6 text-success"></i>
                    </div>
                </article>
            </div>
            <div class="col-12 col-md-4">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Atlet</div>
                            <div class="display-6">{{ $stats['atlet'] ?? 0 }}</div>
                        </div>
                        <i class="bi bi-person-arms-up display-6 text-success"></i>
                    </div>
                </article>
            </div>
            <div class="col-12 col-md-4">
                <article class="card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Orang Tua</div>
                            <div class="display-6">{{ $stats['orang_tua'] ?? 0 }}</div>
                        </div>
                        <i class="bi bi-people display-6 text-success"></i>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section aria-labelledby="rekap-iuran" class="mt-4">
        <h2 id="rekap-iuran" class="h5">Rekapitulasi Iuran Bulan Ini</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <article class="card border-success-subtle shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-success display-6 me-3"></i>
                        <div>
                            <div class="text-muted small">Lunas</div>
                            <div class="h3 mb-0">{{ $dues['lunas'] ?? 0 }}</div>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-12 col-md-6">
                <article class="card border-danger-subtle shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-x-circle-fill text-danger display-6 me-3"></i>
                        <div>
                            <div class="text-muted small">Belum Lunas</div>
                            <div class="h3 mb-0">{{ $dues['belum_lunas'] ?? 0 }}</div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
