<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Akademi Hastinapura Taekwondo</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/logo.webp') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palet "Chemical & Fresh" (Teal/Mint) */
            --color-primary-dark: #099268;
            /* Teal tua (untuk footer) */
            --color-primary: #20c997;
            /* Teal utama */
            --color-primary-light: #63e6be;
            /* Teal muda */
            --color-secondary: #007bff;
            /* Biru segar (untuk aksen) */

            /* Alias untuk variabel lama agar tidak merusak class yg ada */
            --color-maroon-dark: var(--color-primary-dark);
            --color-maroon: var(--color-primary);
            --color-maroon-light: var(--color-primary-light);
            --color-gold: var(--color-primary);
            --color-gold-light: var(--color-primary-light);

            /* Variabel Struktural Tema Terang */
            --color-background: #f8f9fa;
            /* Latar belakang abu-abu sangat muda */
            --color-background-dark: #343a40;
            /* Teks bodi utama (gelap) */
            --color-foreground: #f0f0f0;
            /* Teks terang (untuk footer) */
            --color-card: #ffffff;
            /* Kartu putih */
            --color-card-foreground: #495057;
            /* Teks di dalam kartu (agak gelap) */

            --navbar-height: 70px;
        }


        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            overflow: hidden;
        }

        *,
        *::before,
        *::after {
            box-sizing: inherit;
        }

        body {
            font-family: 'Inter', sans-serif;
            /* Latar belakang terang baru */
            background-color: var(--color-background);
            background-image: linear-gradient(135deg, #ffffff 0%, #e6f9f4 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-background-dark);
            /* Teks default gelap */
            min-height: 100vh;
            width: 100vw;
            overflow: hidden;
        }

        /* Menghapus animasi gradien lama */

        .login-container {
            display: flex;
            flex-wrap: nowrap;
            width: min(100%, 1000px);
            height: auto;
            max-height: calc(100vh - 24px);
            background: var(--color-card);
            /* Kartu putih solid */
            backdrop-filter: none;
            /* Menghapus blur */
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
            /* Bayangan standar */
            position: relative;
            z-index: 1;
            margin: 12px;
        }

        .glow-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.2;
            /* Mengurangi opasitas di latar terang */
            animation: float 10s ease-in-out infinite alternate;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .glow-circle.one {
            background: var(--color-primary);
            /* Warna teal baru */
            width: clamp(140px, 26vw, 360px);
            height: clamp(140px, 26vw, 360px);
            top: 2%;
            right: 2%;
        }

        .glow-circle.two {
            background: var(--color-primary-light);
            /* Warna teal muda baru */
            width: clamp(110px, 22vw, 280px);
            height: clamp(110px, 22vw, 280px);
            bottom: 2%;
            left: 2%;
            animation-delay: 3s;
        }

        @keyframes float {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(30px);
            }
        }

        .login-left {
            flex: 1 1 50%;
            /* Gradien teal baru */
            background: linear-gradient(135deg, var(--color-primary-dark), var(--color-primary));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem 1.5rem;
            z-index: 2;
            min-width: 0;
        }

        .login-left img {
            height: clamp(56px, 8vw, 90px);
            max-width: 100%;
            margin-bottom: 1rem;
            filter: drop-shadow(0 0 6px rgba(255, 255, 255, 0.5));
        }

        .login-left h1 {
            font-weight: 700;
            font-size: 1.9rem;
            color: #fff;
            /* Teks putih */
            margin-bottom: 0.5rem;
        }

        .login-left p {
            font-weight: 400;
            font-size: 1rem;
            max-width: 360px;
            color: rgba(255, 255, 255, 0.85);
            /* Teks putih pudar */
        }

        .login-right {
            flex: 1 1 50%;
            background: var(--color-card);
            /* Latar putih solid */
            backdrop-filter: none;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 2;
            min-width: 0;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: transparent;
            /* Kartu di dalam sekarang transparan */
            backdrop-filter: none;
            border-radius: 20px;
            padding: 1.25rem;
            box-shadow: none;
            /* Menghapus bayangan ganda */
            color: var(--color-background-dark);
            /* Teks gelap */
            border: none;
            /* Menghapus border emas */
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 0.3rem;
            font-size: 1.6rem;
            text-align: center;
            color: var(--color-primary-dark);
            /* Judul teal tua */
        }

        .login-card p {
            color: var(--color-card-foreground);
            /* Teks abu-abu */
            text-align: center;
            margin-bottom: 1rem;
        }

        .input-group-text {
            background: #f1f3f5;
            /* Latar abu-abu muda */
            border: 1px solid #dee2e6;
            /* Border standar */
            border-right: 0;
            color: var(--color-primary);
            /* Ikon teal */
        }

        .form-control {
            background: #f1f3f5;
            /* Latar abu-abu muda */
            border: 1px solid #dee2e6;
            /* Border standar */
            color: var(--color-background-dark);
            /* Teks gelap */
            border-radius: 0 10px 10px 0;
            transition: 0.3s;
        }

        .form-control:focus {
            background: #fff;
            /* Fokus menjadi putih */
            box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.25);
            /* Bayangan fokus teal */
            border-color: var(--color-primary-light);
        }

        .form-control::placeholder {
            color: #adb5bd;
            /* Placeholder abu-abu */
        }

        .btn-primary {
            /* Tombol gradien teal baru */
            background: linear-gradient(90deg, var(--color-primary), var(--color-primary-light));
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 600;
            transition: 0.3s ease;
            color: #fff;
            /* Teks putih */
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, var(--color-primary-light), var(--color-primary));
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            color: var(--color-card-foreground);
            /* Teks footer abu-abu */
            font-size: 0.85rem;
            margin-top: 1.25rem;
        }

        .password-toggle {
            cursor: pointer;
            user-select: none;
            color: var(--color-primary);
            /* Ikon mata teal */
        }

        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
                height: 100vh;
                max-height: 100vh;
                margin: 0;
                border-radius: 0;
            }

            .login-left {
                display: none;
                /* Menyembunyikan panel teal di mobile */
            }

            .login-right {
                flex: 1;
                padding: 1rem;
                overflow: hidden;
            }

            .login-card {
                max-width: 100%;
                background: transparent;
                /* Tetap transparan */
                padding: 1.25rem;
                margin: 0;
                border-radius: 0;
            }
        }

        /* Mengganti override !important */
        .form-control {
            background: #f1f3f5 !important;
            color: var(--color-background-dark) !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 0 10px 10px 0;
            transition: 0.3s;
            box-shadow: none !important;
        }

        .form-control:focus {
            background: #fff !important;
            color: var(--color-background-dark) !important;
            box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.25) !important;
            outline: none !important;
            border-color: var(--color-primary-light) !important;
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 1.25rem;
                border-radius: 0;
            }
        }
    </style>

</head>

<body>
    <div class="glow-circle one"></div>
    <div class="glow-circle two"></div>

    <div class="login-container">
        <div class="login-left">
            <a href="{{ route('root') }}">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo Akademi">
            </a>
            <h1>Akademi Hastinapura Taekwondo</h1>
            <p>Disiplin, Kehormatan, dan Keunggulan dalam Satu Dojang.</p>
        </div>

        <div class="login-right">
            <div class="login-card">
                <div class="text-center d-lg-none mb-4">
                    <a href="{{ route('root') }}">
                        <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" style="height: 70px;">
                    </a>
                </div>

                <h2>Selamat Datang Kembali</h2>
                <p>Masuk untuk melanjutkan perjalananmu di dunia Taekwondo.</p>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com"
                                value="{{ old('email') }}" required autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="••••••••"
                                required>
                            <span class="input-group-text password-toggle" id="togglePassword"><i
                                    class="bi bi-eye"></i></span>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Masuk</button>
                    </div>
                </form>

                <div class="mt-3">
                    <p class="text-center">Belum punya akun?
                        <a href="{{ route('register') }}" class="text-decoration-none"
                            style="color: var(--color-primary); font-weight: 500;">Daftar
                            Sekarang</a>
                    </p>
                </div>

                <footer>
                    &copy; <span id="year"></span> Akademi Hastinapura Taekwondo
                </footer>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        toggle.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            toggle.innerHTML = type === 'password' ?
                '<i class="bi bi-eye"></i>' :
                '<i class="bi bi-eye-slash"></i>';
        });
    </script>
</body>

</html>
