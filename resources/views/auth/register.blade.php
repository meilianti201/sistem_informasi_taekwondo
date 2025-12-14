<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Atlet - Akademi Hastinapura Taekwondo</title>
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/logo.webp') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary-dark: #099268;
            --color-primary: #20c997;
            --color-primary-light: #63e6be;
            --color-secondary: #007bff;

            --color-maroon-dark: var(--color-primary-dark);
            --color-maroon: var(--color-primary);
            --color-maroon-light: var(--color-primary-light);
            --color-gold: var(--color-primary);
            --color-gold-light: var(--color-primary-light);

            --color-background: #f8f9fa;
            --color-background-dark: #343a40;
            --color-foreground: #f0f0f0;
            --color-card: #ffffff;
            --color-card-foreground: #495057;

            --navbar-height: 70px;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            overflow-x: hidden;
            width: 100%;
        }

        *,
        *::before,
        *::after {
            box-sizing: inherit;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-background);
            background-image: linear-gradient(135deg, #ffffff 0%, #e6f9f4 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-background-dark);
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            flex-wrap: nowrap;
            width: min(100%, 1000px);
            max-width: min(100%, 1000px);
            height: auto;
            max-height: calc(100vh - 24px);
            background: var(--color-card);
            backdrop-filter: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
            margin: 12px;
        }

        .glow-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.2;
            animation: float 10s ease-in-out infinite alternate;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            will-change: transform;
            max-width: 45vw;
            max-height: 45vw;
        }

        .glow-circle.one {
            background: var(--color-primary);
            width: clamp(140px, 26vw, 360px);
            height: clamp(140px, 26vw, 360px);
            top: 2%;
            right: 2%;
        }

        .glow-circle.two {
            background: var(--color-primary-light);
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
            margin-bottom: 0.5rem;
        }

        .login-left p {
            font-weight: 400;
            font-size: 1rem;
            max-width: 360px;
            color: rgba(255, 255, 255, 0.85);
        }

        .login-right {
            flex: 1 1 50%;
            background: var(--color-card);
            backdrop-filter: none;
            display: flex;
            justify-content: center;
            padding: 1rem;
            z-index: 2;
            min-width: 0;
            overflow-y: auto;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: transparent;
            backdrop-filter: none;
            border-radius: 20px;
            padding: 1.25rem;
            box-shadow: none;
            color: var(--color-background-dark);
            border: none;
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 0.3rem;
            font-size: 1.6rem;
            text-align: center;
            color: var(--color-primary-dark);
        }

        .login-card p {
            color: var(--color-card-foreground);
            text-align: center;
            margin-bottom: 1rem;
        }

        .input-group-text {
            background: #f1f3f5;
            border: 1px solid #dee2e6;
            border-right: 0;
            color: var(--color-primary);
        }

        .form-control {
            background: #f1f3f5;
            border: 1px solid #dee2e6;
            color: var(--color-background-dark);
            border-radius: 0 10px 10px 0;
            transition: 0.3s;
        }

        .form-control:not(:last-child) {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .input-group-text:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.25);
            border-color: var(--color-primary-light);
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--color-primary), var(--color-primary-light));
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 600;
            transition: 0.3s ease;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            color: var(--color-card-foreground);
            font-size: 0.85rem;
            margin-top: 1.25rem;
        }

        .password-toggle {
            cursor: pointer;
            user-select: none;
            color: var(--color-primary);
            background: #f1f3f5;
            border: 1px solid #dee2e6;
            border-left: 0;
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
            }

            .login-right {
                flex: 1;
                padding: 1rem;
            }

            .login-card {
                max-width: 100%;
                background: transparent;
                padding: 1.25rem;
                margin: 0;
                border-radius: 0;
            }
        }

        .form-control {
            background: #f1f3f5 !important;
            color: var(--color-background-dark) !important;
            border: 1px solid #dee2e6 !important;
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
                <p>Daftar untuk melanjutkan perjalananmu di dunia Taekwondo.</p>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.attempt') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="name" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda"
                                value="{{ old('name') }}" required autofocus>
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com"
                                value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="date_of_birth" class="form-label fw-semibold">Tanggal Lahir</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-date-fill"></i></span>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                value="{{ old('date_of_birth') }}" required>
                        </div>
                        @error('date_of_birth')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label fw-semibold">Jenis Kelamin</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                            <select name="gender" id="gender"
                                class="form-control @error('gender') is-invalid @enderror" required>
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('gender')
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

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                placeholder="••••••••" required>
                            <span class="input-group-text password-toggle" id="togglePasswordConfirmation"><i
                                    class="bi bi-eye"></i></span>
                        </div>
                        @error('password_confirmation')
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
                        <button type="submit" class="btn btn-primary btn-lg">Daftar</button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none"
                        style="color: var(--color-primary-dark);">Masuk di sini</a>
                </div>

                <footer>
                    &copy; <span id="year"></span> Akademi Hastinapura Taekwondo
                </footer>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        function setupPasswordToggle(toggleId, passwordId) {
            const toggleElement = document.getElementById(toggleId);
            const passwordElement = document.getElementById(passwordId);

            if (!toggleElement || !passwordElement) {
                console.warn(`Elemen toggle (${toggleId}) atau password (${passwordId}) tidak ditemukan.`);
                return;
            }

            toggleElement.addEventListener('click', () => {
                const type = passwordElement.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordElement.setAttribute('type', type);

                toggleElement.innerHTML = type === 'password' ?
                    '<i class="bi bi-eye"></i>' :
                    '<i class="bi bi-eye-slash"></i>';
            });
        }

        setupPasswordToggle('togglePassword', 'password');
        setupPasswordToggle('togglePasswordConfirmation', 'password_confirmation');
    </script>
</body>

</html>
