<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akademi Hastinapura Taekwondo</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/logo.webp') }}" />
    <link href="{{ asset('assets/vendor/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/index.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap" rel="stylesheet">
</head>

<body>

    @php
        $stats = $stats ?? [
            'athletes' => 0,
            'locations' => 0,
            'coaches' => 0,
            'achievements' => 0,
        ];
    @endphp

    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top"
        style="--bs-navbar-height: var(--navbar-height);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('root') }}">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" width="30" height="30"
                    class="d-inline-block align-text-top me-2 rounded-circle">
                Hastinapura Taekwondo
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#benefits">Manfaat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#programs">Program</a>
                    </li>
                </ul>
                @if (Auth::check())
                    @php
                        $roleMap = [
                            'admin' => 'admin',
                            'pelatih' => 'coach',
                            'atlet' => 'athlete',
                            'orang_tua' => 'parent',
                        ];

                        $userRole = Auth::user()->role;

                        $route = $roleMap[$userRole] ?? 'default';
                    @endphp

                    <a href="{{ route($route . '.dashboard') }}" class="btn btn-outline-gold me-3">
                        Dashboard
                        <i class="bi bi-speedometer2 ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-gold">
                        Masuk
                        <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <section id="hero" class="bg-gradient-hero d-flex align-items-center position-relative overflow-hidden">
        <div class="hero-decorative-blur"
            style="width: 20rem; height: 20rem; top: 10%; left: 5%; background-color: var(--color-gold); animation: float 5s ease-in-out infinite;">
        </div>
        <div class="hero-decorative-blur"
            style="width: 25rem; height: 25rem; bottom: 10%; right: 5%; background-color: var(--color-gold); animation: float 4s ease-in-out infinite; animation-delay: 1s;">
        </div>

        <div class="container position-relative py-5" style="z-index: 10;">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 text-center text-lg-start animate-fade-in">
                    <div class="d-flex justify-content-center justify-content-lg-start mb-4">
                        <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo Akademi Hastinapura Taekwondo"
                            class="object-fit-contain drop-shadow-glow animate-float"
                            style="width: 160px; height: 160px;">
                    </div>

                    <div class="mb-4">
                        <h1 class="display-3 fw-bold text-gold lh-tight">
                            Akademi Hastinapura<br>
                            <span class="text-gold-light">Taekwondo</span>
                        </h1>
                        <p class="fs-4 text-foreground-90 fw-light">
                            Disiplin, Kehormatan, dan Keunggulan dalam Satu Dojang.
                        </p>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <a href="{{ route('register') }}" class="btn btn-gradient-accent btn-lg group">
                            Daftar Sekarang
                            <i class="bi bi-arrow-right ms-2 group-hover-translate-x-1 transition-all"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="bg-card-80 backdrop-blur-sm p-4 p-md-5 rounded-4 shadow-card border border-light"
                        style="--bs-border-opacity: 0.1;">
                        <h2 class="display-6 fw-bold text-gold mb-3 text-center">
                            Selamat Datang Kembali
                        </h2>
                        <p class="fs-5 text-card-foreground-80 text-center mb-4">
                            Masuk untuk melanjutkan perjalananmu di dunia Taekwondo.
                        </p>

                        <div class="bg-muted-30 p-4 rounded-3">
                            <h3 class="fs-4 fw-semibold text-gold mb-3">Program Kami</h3>
                            <ul class="list-unstyled mb-0">
                                <li class="d-flex align-items-center gap-2 mb-2 text-card-foreground-80">
                                    <span class="w-2-h-2 bg-gold rounded-circle"></span>
                                    Kelas Anak (5-12 tahun)
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-2 text-card-foreground-80">
                                    <span class="w-2-h-2 bg-gold rounded-circle"></span>
                                    Kelas Remaja (13-17 tahun)
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-2 text-card-foreground-80">
                                    <span class="w-2-h-2 bg-gold rounded-circle"></span>
                                    Kelas Dewasa (18+ tahun)
                                </li>
                                <li class="d-flex align-items-center gap-2 text-card-foreground-80">
                                    <span class="w-2-h-2 bg-gold rounded-circle"></span>
                                    Program Kompetisi
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-background position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="text-center mb-5 animate-fade-in">
                        <h2 class="display-4 fw-bold text-gold mb-3">
                            Tentang Kami
                        </h2>
                        <div class="bg-gradient-accent mx-auto mb-4" style="width: 100px; height: 4px;"></div>
                    </div>

                    <div class="animate-slide-up">
                        <div class="bg-card-60 backdrop-blur-sm p-4 p-md-5 rounded-4 shadow-card border border-light mb-5"
                            style="--bs-border-opacity: 0.1;">
                            <h3 class="fs-2 fw-bold text-gold mb-4">
                                {{ config('app.name', 'Akademi Hastinapura Taekwondo') }}
                            </h3>
                            <div class="fs-5 text-card-foreground-90" style="line-height: 1.7;">
                                <p>
                                    Kami adalah akademi bela diri taekwondo yang berkomitmen untuk mengembangkan
                                    <span class="text-gold fw-semibold"> disiplin, kehormatan, dan keunggulan </span>
                                    dalam setiap dojang kami.
                                </p>
                                <p>
                                    Dengan Pelatih bersertifikat dan program pelatihan terstruktur, kami melayani
                                    berbagai tingkat usia mulai dari anak-anak hingga dewasa. Setiap siswa dibimbing
                                    untuk mencapai potensi maksimal mereka, baik dalam aspek teknik maupun karakter.
                                </p>
                                <p class="text-gold-light fw-semibold fs-4 fst-italic border-l-gold ps-3 my-4">
                                    "Disiplin, Kehormatan, dan Keunggulan dalam Satu Dojang"
                                </p>
                            </div>
                        </div>

                        <div class="row g-4 animate-slide-up">
                            <div class="col-sm-6 col-lg-3">
                                <div class="bg-card-60 backdrop-blur-sm p-4 rounded-3 shadow-card border border-light text-center transition-all stats-card"
                                    style="--bs-border-opacity: 0.1; animation-delay: 0.1s;">
                                    <i class="bi bi-people display-3 text-gold mx-auto mb-3"></i>
                                    <div class="fs-2 fw-bold text-gold-light mb-2">
                                        {{ number_format($stats['athletes']) }}
                                    </div>
                                    <div class="text-sm text-card-foreground-80">
                                        Taekwondoin Aktif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="bg-card-60 backdrop-blur-sm p-4 rounded-3 shadow-card border border-light text-center transition-all stats-card"
                                    style="--bs-border-opacity: 0.1; animation-delay: 0.2s;">
                                    <i class="bi bi-geo-alt display-3 text-gold mx-auto mb-3"></i>
                                    <div class="fs-2 fw-bold text-gold-light mb-2">
                                        {{ number_format($stats['locations']) }}
                                    </div>
                                    <div class="text-sm text-card-foreground-80">
                                        Lokasi Dojang
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="bg-card-60 backdrop-blur-sm p-4 rounded-3 shadow-card border border-light text-center transition-all stats-card"
                                    style="--bs-border-opacity: 0.1; animation-delay: 0.3s;">
                                    <i class="bi bi-mortarboard display-3 text-gold mx-auto mb-3"></i>
                                    <div class="fs-2 fw-bold text-gold-light mb-2">
                                        {{ number_format($stats['coaches']) }}
                                    </div>
                                    <div class="text-sm text-card-foreground-80">
                                        Pelatih Bersertifikat
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="bg-card-60 backdrop-blur-sm p-4 rounded-3 shadow-card border border-light text-center transition-all stats-card"
                                    style="--bs-border-opacity: 0.1; animation-delay: 0.4s;">
                                    <i class="bi bi-trophy display-3 text-gold mx-auto mb-3"></i>
                                    <div class="fs-2 fw-bold text-gold-light mb-2">
                                        {{ number_format($stats['achievements']) }}
                                    </div>
                                    <div class="text-sm text-card-foreground-80">
                                        Prestasi Dicapai
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="benefits" class="py-5 bg-gradient-primary position-relative overflow-hidden">
        <div class="decorative-bar position-absolute top-0 start-0 w-100"></div>

        <div class="container position-relative" style="z-index: 10;">
            <div class="text-center mb-5 animate-fade-in">
                <h2 class="display-4 fw-bold text-gold mb-3">
                    Manfaat Berlatih Taekwondo
                </h2>
                <p class="fs-5 col-lg-8 mx-auto">
                    Lebih dari sekedar bela diri, taekwondo membentuk karakter dan kepribadian yang kuat
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm p-5 rounded-3 shadow-card border border-light transition-all group animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.1s;">
                        <div class="bg-gradient-accent rounded-3 d-flex align-items-center justify-content-center mb-4 group-hover-scale-110 transition-all"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-shield-check fs-2 text-white"></i>
                        </div>
                        <h3 class="fs-4 fw-bold text-gold mb-3">
                            Meningkatkan Disiplin
                        </h3>
                        <p class="text-card-foreground-80">
                            Membangun karakter dan kedisiplinan melalui latihan terstruktur
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm p-5 rounded-3 shadow-card border border-light transition-all group animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.2s;">
                        <div class="bg-gradient-accent rounded-3 d-flex align-items-center justify-content-center mb-4 group-hover-scale-110 transition-all"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-heart-pulse fs-2 text-white"></i>
                        </div>
                        <h3 class="fs-4 fw-bold text-gold mb-3">
                            Kesehatan Fisik & Mental
                        </h3>
                        <p class="text-card-foreground-80">
                            Meningkatkan kebugaran, fleksibilitas, dan kesehatan mental
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm p-5 rounded-3 shadow-card border border-light transition-all group animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.3s;">
                        <div class="bg-gradient-accent rounded-3 d-flex align-items-center justify-content-center mb-4 group-hover-scale-110 transition-all"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-people fs-2 text-white"></i>
                        </div>
                        <h3 class="fs-4 fw-bold text-gold mb-3">
                            Rasa Hormat & Sopan Santun
                        </h3>
                        <p class="text-card-foreground-80">
                            Mengajarkan nilai-nilai kehormatan dan sikap menghormati
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm p-5 rounded-3 shadow-card border border-light transition-all group animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.4s;">
                        <div class="bg-gradient-accent rounded-3 d-flex align-items-center justify-content-center mb-4 group-hover-scale-110 transition-all"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-bullseye fs-2 text-white"></i>
                        </div>
                        <h3 class="fs-4 fw-bold text-gold mb-3">
                            Fokus & Konsentrasi
                        </h3>
                        <p class="text-card-foreground-80">
                            Melatih kemampuan fokus dan konsentrasi dalam setiap gerakan
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm p-5 rounded-3 shadow-card border border-light transition-all group animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.5s;">
                        <div class="bg-gradient-accent rounded-3 d-flex align-items-center justify-content-center mb-4 group-hover-scale-110 transition-all"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-award fs-2 text-white"></i>
                        </div>
                        <h3 class="fs-4 fw-bold text-gold mb-3">
                            Percaya Diri
                        </h3>
                        <p class="text-card-foreground-80">
                            Membangun kepercayaan diri melalui pencapaian bertahap
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm p-5 rounded-3 shadow-card border border-light transition-all group animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.6s;">
                        <div class="bg-gradient-accent rounded-3 d-flex align-items-center justify-content-center mb-4 group-hover-scale-110 transition-all"
                            style="width: 64px; height: 64px;">
                            <i class="bi bi-graph-up-arrow fs-2 text-white"></i>
                        </div>
                        <h3 class="fs-4 fw-bold text-gold mb-3">
                            Meningkatkan Imunitas
                        </h3>
                        <p class="text-card-foreground-80">
                            Memperkuat sistem imun tubuh melalui olahraga teratur
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="decorative-bar position-absolute bottom-0 start-0 w-100"></div>
    </section>

    <section id="programs" class="py-5 bg-gradient-hero position-relative overflow-hidden">
        <div class="hero-decorative-blur"
            style="width: 25rem; height: 25rem; top: 20%; right: 20%; background-color: var(--color-gold);"></div>
        <div class="hero-decorative-blur"
            style="width: 25rem; height: 25rem; bottom: 20%; left: 20%; background-color: var(--color-gold);"></div>

        <div class="container position-relative" style="z-index: 10;">
            <div class="text-center mb-5 animate-fade-in">
                <h2 class="display-4 fw-bold text-gold mb-3">
                    Program Latihan
                </h2>
                <p class="fs-5 col-lg-8 mx-auto">
                    Program yang disesuaikan dengan tingkat kemampuan dan tujuan masing-masing siswa
                </p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm rounded-4 shadow-card border border-light overflow-hidden transition-all group program-card animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.15s;">
                        <div class="p-4 program-header-1">
                            <i class="bi bi-people display-3 text-white mb-3"></i>
                            <h3 class="fs-2 fw-bold text-white mb-1">
                                Program Dasar
                            </h3>
                            <p class="text-white-50 text-sm mb-0">
                                Untuk Pemula
                            </p>
                        </div>
                        <div class="p-4">
                            <p class="text-card-foreground-80 mb-4">
                                Pembelajaran fundamental taekwondo dengan fokus pada teknik dasar, poomsae, dan
                                pembentukan karakter
                            </p>
                            <ul class="list-unstyled mb-4">
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Teknik dasar tendangan &
                                        pukulan</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Poomsae (jurus) dasar</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Etika & filosofi taekwondo</span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Persiapan ujian kenaikan sabuk</span>
                                </li>
                            </ul>
                            {{-- <button class="btn btn-outline-gold w-100 group">
                                Pelajari Lebih Lanjut
                                <i class="bi bi-arrow-right ms-2 group-hover-translate-x-1 transition-all"></i>
                            </button> --}}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm rounded-4 shadow-card border border-light overflow-hidden transition-all group program-card animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.3s;">
                        <div class="p-4 program-header-2">
                            <i class="bi bi-lightning-charge display-3 text-white mb-3"></i>
                            <h3 class="fs-2 fw-bold text-white mb-1">
                                Program Intensif
                            </h3>
                            <p class="text-white-50 text-sm mb-0">
                                Untuk Siswa Berpengalaman
                            </p>
                        </div>
                        <div class="p-4">
                            <p class="text-card-foreground-80 mb-4">
                                Pelatihan intensif untuk meningkatkan kemampuan teknik, stamina, dan persiapan kompetisi
                            </p>
                            <ul class="list-unstyled mb-4">
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Teknik lanjutan & kombinasi</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Sparring & pertahanan diri</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Kondisi fisik & mental</span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Strategi kompetisi</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="bg-card-60 backdrop-blur-sm rounded-4 shadow-card border border-light overflow-hidden transition-all group program-card animate-slide-up"
                        style="--bs-border-opacity: 0.1; animation-delay: 0.45s;">
                        <div class="p-4 program-header-3">
                            <i class="bi bi-trophy display-3 text-white mb-3"></i>
                            <h3 class="fs-2 fw-bold text-white mb-1">
                                Program Kompetisi
                            </h3>
                            <p class="text-white-50 text-sm mb-0">
                                Untuk Atlet
                            </p>
                        </div>
                        <div class="p-4">
                            <p class="text-card-foreground-80 mb-4">
                                Program khusus bagi siswa yang ingin berkompetisi di tingkat regional, nasional, hingga
                                internasional
                            </p>
                            <ul class="list-unstyled mb-4">
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Persiapan kompetisi intensif</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Analisis video & strategi</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Mental coaching</span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <div class="w-1-5-h-1-5 bg-gold rounded-circle mt-2 flex-shrink-0"></div>
                                    <span class="text-card-foreground-80 text-sm">Simulasi pertandingan</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-card-60 backdrop-blur-sm p-4 p-md-5 rounded-4 shadow-card border border-light text-center animate-fade-in"
                style="--bs-border-opacity: 0.1;">
                <h3 class="fs-2 fw-bold text-gold mb-3">
                    Siap Memulai Perjalanan Anda?
                </h3>
                <p class="fs-5 text-card-foreground-80 mb-4 col-lg-8 mx-auto">
                    Bergabunglah dengan ratusan siswa yang telah merasakan manfaat taekwondo dalam kehidupan mereka
                </p>
                <a href="{{ route('register') }}" class="btn btn-gradient-accent btn-lg">
                    Daftar Sekarang
                    <i class="bi bi-arrow-right ms-2 group-hover-translate-x-1 transition-all"></i>
                </a>
            </div>
        </div>
    </section>

    <footer id="footer" class="bg-maroon-dark text-light pt-5 pb-4">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-xl-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <a href="{{ route('root') }}">
                            <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo"
                                class="object-fit-contain" style="width: 48px; height: 48px;">
                        </a>
                        <div>
                            <h3 class="fw-bold fs-5 mb-0">
                                {{ config('app.name', 'Akademi Hastinapura Taekwondo') }}</h3>
                        </div>
                    </div>
                    <p class="text-sm text-foreground-80">
                        Disiplin, Kehormatan, dan Keunggulan dalam Satu Dojang.
                    </p>
                </div>

                <div class="col-xl-1 d-none d-xl-block"></div>

                <div class="col-md-4 col-lg-5">
                    <h4 class="fw-bold mb-3 fs-5">Kontak</h4>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-geo-alt fs-6" style="margin-top: 2px;"></i>
                            <span class="text-foreground-80 text-sm">
                                Jl. Contoh No. 123, Pontianak, Kalimantan Barat
                            </span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-telephone fs-6 "></i>
                            <span class="text-foreground-80 text-sm">+62 812-3456-7890</span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-envelope fs-6 "></i>
                            <span class="text-foreground-80 text-sm">info@hastinapura-tkd.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-top-white-20 pt-4 text-center">
                <p class="text-sm text-foreground-70 mb-0">
                    © <span id="current-year"></span> {{ config('app.name', 'Akademi Hastinapura Taekwondo') }}
                </p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>

    <script>
        document.getElementById('current-year').textContent = new Date().getFullYear();

        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        const navCollapse = document.querySelector('.navbar-collapse.collapse');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (navCollapse.classList.contains('show')) {
                    const toggler = document.querySelector('.navbar-toggler');
                    if (toggler) {
                        toggler.click();
                    }
                }
            });
        });
    </script>

</body>

</html>
