@extends('layouts.app')

@section('title', 'Buat Pengumuman')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Buat Pengumuman</h1>
        <p class="text-muted mb-0">Kirimkan informasi penting kepada atlet dan orang tua secara serentak.</p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-buat-pengumuman">
        <h2 id="form-buat-pengumuman" class="visually-hidden">Formulir Pengumuman</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.announcements.store') }}" class="row g-3">
                    @csrf

                    <div class="col-12">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}"
                            placeholder="Contoh: Uji Kenaikan Tingkat Bulan Ini" required />
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="content" class="form-label">Isi Pengumuman</label>
                        <textarea id="content" name="content" class="form-control" rows="6" placeholder="Tulis isi pengumuman..."
                            required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="publish_now"
                                name="publish_now" @checked(old('publish_now'))>
                            <label class="form-check-label" for="publish_now">
                                Publikasikan sekarang (kirim email notifikasi)
                            </label>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-send me-1"></i>Kirim</button>
                        <a href="{{ route('coach.announcements.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
