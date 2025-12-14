@extends('layouts.app')

@section('title', 'Dashboard Atlet')

@section('content')
    <header class="mb-4">
        <h1 class="h3">Dashboard Atlet</h1>
        <p class="text-muted">Halo, {{ auth()->user()->name }}. Berikut ringkasan terbaru.</p>
        <hr>
    </header>

    <section aria-labelledby="jadwal-berikutnya">
        <h2 id="jadwal-berikutnya" class="h5">Jadwal Latihan Berikutnya</h2>
        @if ($nextSessions->count())
            <div class="card border-success">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $nextSessions[0]->title ?? 'Sesi Latihan' }}</div>
                        <div class="small text-muted">{{ $nextSessions[0]->start_at?->translatedFormat('d M Y H:i') }} @
                            {{ $nextSessions[0]->location?->name ?? 'Lokasi' }}</div>
                    </div>
                    <a href="{{ route('athlete.sessions.index') }}" class="btn btn-outline-success btn-sm">Lihat</a>
                </div>
            </div>
        @else
            <div class="alert alert-info">Belum ada jadwal latihan mendatang.</div>
        @endif
    </section>

    <section class="mt-4" aria-labelledby="tautan-cepat">
        <h2 id="tautan-cepat" class="h5">Tautan Cepat</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('athlete.belt-progressions.index') }}"
                    class="card h-100 text-decoration-none border-success">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-award me-3 fs-3 text-success"></i>
                        <div>
                            <div class="fw-semibold">Riwayat Kenaikan Sabuk</div>
                            <div class="small text-muted">Lihat jejak kenaikan tingkat sabuk Anda</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('athlete.achievements.index') }}" class="card h-100 text-decoration-none border-success">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-trophy me-3 fs-3 text-success"></i>
                        <div>
                            <div class="fw-semibold">Riwayat Prestasi</div>
                            <div class="small text-muted">Lihat daftar prestasi dan pencapaian</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('athlete.attendances.index') }}" class="card h-100 text-decoration-none border-success">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-clipboard-check me-3 fs-3 text-success"></i>
                        <div>
                            <div class="fw-semibold">Riwayat Kehadiran</div>
                            <div class="small text-muted">Pantau rekap kehadiran Anda</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('athlete.payments.index') }}" class="card h-100 text-decoration-none border-success">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-cash-coin me-3 fs-3 text-success"></i>
                        <div>
                            <div class="fw-semibold">Status Iuran</div>
                            <div class="small text-muted">Status bulan ini & riwayat pembayaran</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection
