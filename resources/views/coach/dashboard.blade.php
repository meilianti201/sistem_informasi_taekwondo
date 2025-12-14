@extends('layouts.app')

@section('title', 'Dashboard Pelatih')

@section('content')
    <header class="mb-4">
        <h1 class="h3">Dashboard Pelatih</h1>
        <p class="text-muted">Ringkasan kegiatan Anda.</p>
        <hr>
    </header>

    <section aria-labelledby="jadwal-terdekat">
        <h2 id="jadwal-terdekat" class="h5">Jadwal Latihan Terdekat</h2>
        <div class="list-group">
            @forelse ($nextSessions as $s)
                <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    href="{{ route('coach.sessions.edit', $s) }}">
                    <div>
                        <div class="fw-semibold">{{ $s->title ?? 'Sesi Latihan' }}</div>
                        <div class="small text-muted">{{ $s->start_at?->translatedFormat('d M Y H:i') }} @
                            {{ $s->location?->name ?? 'Lokasi' }}</div>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>
            @empty
                <div class="alert alert-success">Belum ada jadwal latihan mendatang.</div>
            @endforelse
        </div>
    </section>

    <section class="mt-4">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="card h-100 border-success">
                    <div class="card-body">
                        <h3 class="h6">Kelola Jadwal Latihan</h3>
                        <p class="text-muted small mb-3">Fitur akan segera dikembangkan.</p>
                        <a href="{{ route('placeholder', ['title' => 'Kelola Jadwal Latihan']) }}"
                            class="btn btn-outline-success btn-sm">Buka</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="card h-100 border-success">
                    <div class="card-body">
                        <h3 class="h6">Kelola Kehadiran Atlet</h3>
                        <p class="text-muted small mb-3">Fitur akan segera dikembangkan.</p>
                        <a href="{{ route('placeholder', ['title' => 'Kelola Kehadiran Atlet']) }}"
                            class="btn btn-outline-success btn-sm">Buka</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
