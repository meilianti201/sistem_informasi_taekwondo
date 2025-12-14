@extends('layouts.app')

@section('title', 'Catat Kehadiran Atlet')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Catat Kehadiran Atlet</h1>
        <p class="text-muted mb-0">Sesi:
            {{ $session->title ?? 'Latihan - ' . optional($session->start_at)->format('d M Y H:i') }} @if ($session->location)
                • Lokasi: {{ $session->location->name }}
            @endif
        </p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-kehadiran">
        <h2 id="form-kehadiran" class="visually-hidden">Formulir Kehadiran</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.attendances.update', $session) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 45%">Nama Atlet</th>
                                        <th style="width: 35%">Status</th>
                                        <th style="width: 20%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($athletes as $i => $ath)
                                        @php
                                            $user = $ath->user;
                                            $att = $existing[$ath->id] ?? null;
                                        @endphp
                                        <tr>
                                            <td>
                                                <input type="hidden" name="records[{{ $i }}][athlete_id]"
                                                    value="{{ $ath->id }}" />
                                                <span class="fw-semibold">{{ $user?->name ?? 'Atlet #' . $ath->id }}</span>
                                            </td>
                                            <td>
                                                <select name="records[{{ $i }}][status]"
                                                    class="form-select form-select-sm" required>
                                                    @foreach ($statuses as $val => $label)
                                                        <option value="{{ $val }}" @selected(old("records.$i.status", $att->status ?? 'absen') === $val)>
                                                            {{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="records[{{ $i }}][remarks]"
                                                    class="form-control form-control-sm" placeholder="Opsional"
                                                    value="{{ old("records.$i.remarks", $att->remarks ?? '') }}" />
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Belum ada atlet di bawah
                                                bimbingan Anda.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="{{ route('coach.attendances.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
