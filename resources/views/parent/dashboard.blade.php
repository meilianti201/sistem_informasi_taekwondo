@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')
    <header class="mb-4">
        <h1 class="h3">Dashboard Orang Tua</h1>
        <p class="text-muted">Ringkasan untuk anak Anda.</p>
        <hr>
    </header>

    <section aria-labelledby="informasi-anak">
        <h2 id="informasi-anak" class="h5">Informasi Anak</h2>
        @if ($child)
            <div class="card mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $child->user?->name }}</div>
                        <div class="small text-muted">Pelatih: {{ $child->coach?->user?->name ?? '-' }} | Sabuk:
                            {{ $child->belt?->name ?? '-' }}</div>
                    </div>
                    <i class="bi bi-person-fill text-secondary fs-2"></i>
                </div>
            </div>
        @else
            <div class="alert alert-warning">Belum ada data anak terhubung.</div>
        @endif
    </section>

    <section aria-labelledby="jadwal-anak">
        <h2 id="jadwal-anak" class="h5">Jadwal Latihan Terdekat</h2>
        @if ($nextSessions->count())
            <ul class="list-group">
                @foreach ($nextSessions as $s)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $s->title ?? 'Sesi Latihan' }}</div>
                            <div class="small text-muted">{{ $s->start_at?->translatedFormat('d M Y H:i') }} @
                                {{ $s->location?->name ?? 'Lokasi' }}</div>
                        </div>
                        <a href="{{ route('placeholder', ['title' => 'Detail Jadwal Anak']) }}"
                            class="btn btn-outline-primary btn-sm">Detail</a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-info">Belum ada jadwal latihan mendatang.</div>
        @endif
    </section>

    <section class="mt-4" aria-labelledby="tautan-cepat">
        <h2 id="tautan-cepat" class="h5">Tautan Cepat</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('parent.belt-progressions.index') }}" class="card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-award me-3 fs-3 text-primary"></i>
                        <div>
                            <div class="fw-semibold">Riwayat Kenaikan Sabuk</div>
                            <div class="small text-muted">Lihat jejak kenaikan tingkat sabuk anak Anda</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('parent.achievements.index') }}" class="card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-trophy me-3 fs-3 text-warning"></i>
                        <div>
                            <div class="fw-semibold">Riwayat Prestasi</div>
                            <div class="small text-muted">Lihat daftar prestasi dan pencapaian anak Anda</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('parent.attendances.index') }}" class="card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-clipboard-check me-3 fs-3 text-info"></i>
                        <div>
                            <div class="fw-semibold">Riwayat Kehadiran</div>
                            <div class="small text-muted">Pantau rekap kehadiran anak Anda</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('parent.payments.index') }}" class="card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-cash-coin me-3 fs-3 text-success"></i>
                        <div>
                            <div class="fw-semibold">Status Iuran</div>
                            <div class="small text-muted">Status bulan ini & riwayat pembayaran anak Anda</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection
