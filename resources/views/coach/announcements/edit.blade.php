@extends('layouts.app')

@section('title', 'Ubah Pengumuman')

@section('content')
    <header class="mb-3">
        <h1 class="h4 mb-1">Ubah Pengumuman</h1>
        <p class="text-muted mb-0">Perbarui konten pengumuman.
            @if (!$announcement->published_at)
                Centang "Publikasikan sekarang" untuk mengirim email notifikasi.
            @endif
        </p>
    </header>

    @include('components.alerts')

    <section aria-labelledby="form-ubah-pengumuman">
        <h2 id="form-ubah-pengumuman" class="visually-hidden">Formulir Ubah Pengumuman</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('coach.announcements.update', $announcement) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-12">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" id="title" name="title" class="form-control"
                            value="{{ old('title', $announcement->title) }}" required />
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="content" class="form-label">Isi Pengumuman</label>
                        <textarea id="content" name="content" class="form-control" rows="6" required>{{ old('content', $announcement->content) }}</textarea>
                        @error('content')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    @if (!$announcement->published_at)
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="publish_now"
                                    name="publish_now" @checked(old('publish_now'))>
                                <label class="form-check-label" for="publish_now">
                                    Publikasikan sekarang (kirim email notifikasi)
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="{{ route('coach.announcements.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
