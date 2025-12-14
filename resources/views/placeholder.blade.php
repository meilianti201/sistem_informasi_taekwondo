@extends('layouts.app')

@section('title', $title ?? 'Dalam Pengembangan')

@section('content')
    <section class="text-center py-5" aria-labelledby="judul-placeholder">
        <h1 id="judul-placeholder" class="h3 mb-3">{{ $title ?? 'Fitur' }}</h1>
        <p class="lead">Fitur akan segera dikembangkan.</p>
        <p class="text-muted">Terima kasih atas kesabaran Anda. Tim kami sedang bekerja untuk menghadirkan fitur ini.</p>
        <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <div class="mt-4">
            <img src="{{ asset('assets/images/logo.webp') }}" alt="Dalam pengembangan" class="img-fluid"
                style="max-height: 240px;">
        </div>
    </section>
@endsection
