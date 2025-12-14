@php
    $roleMap = [
        'admin' => 'admin',
        'pelatih' => 'coach',
        'atlet' => 'athlete',
        'orang_tua' => 'parent',
    ];

    $route = $roleMap[Auth()->user()->role] ?? 'default';

    $roleColors = [
        'admin' => 'bg-primary',
        'pelatih' => 'bg-info',
        'atlet' => 'bg-warning',
        'orang_tua' => 'bg-danger',
        'default' => 'bg-success', // Default for other roles or if role not found
    ];
    $userRole = auth()->user()->role ?? 'default';
    $badgeColorClass = $roleColors[$userRole] ?? $roleColors['default'];
@endphp


<header class="navbar navbar-expand-lg navbar-light bg-green" role="banner">
    <div class="container-fluid">
        <button class="btn btn-outline-secondary d-lg-none mx-2" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas" aria-label="Buka Menu">
            <i class="bi bi-list"></i>
        </button>

        <a class="navbar-brand d-flex align-items-center" href="{{ route($route . '.dashboard') }}"
            aria-label="Beranda">
            <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo" width="32" height="32">

            <span class="ms-2 d-none d-md-inline brand-text">
                {{ config('app.name', 'Akademi Hastinapura Taekwondo') }}
            </span>
        </a>

        <div class="ms-auto d-flex align-items-center">
            @auth
                <div class="dropdown">
                    <button class="btn btn-outline-success d-flex align-items-center gap-2 dropdown-toggle px-2 py-1"
                        type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false" style="min-width: 0;">
                        <span class="d-inline-block rounded-circle overflow-hidden border"
                            style="width:32px;height:32px;background:#f8f9fa;">
                            <i
                                class="bi bi-person-circle fs-3 text-success d-flex justify-content-center align-items-center w-100 h-100"></i>
                        </span>
                        <span class="d-flex align-items-center ms-1 gap-2">
                            <span class="fw-semibold text-truncate"
                                style="max-width:100px;">{{ auth()->user()->name }}</span>
                            <span class="badge {{ $badgeColorClass }} text-uppercase"
                                style="font-size:0.85em;">{{ str_replace('_', ' ', auth()->user()->role) }}
                            </span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2" aria-labelledby="userMenu"
                        style="min-width:180px;">
                        <li class="mb-1">
                            <span
                                class="dropdown-item-text text-uppercase fw-bold small">{{ str_replace('_', ' ', auth()->user()->role) }}
                            </span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2"><i
                                        class="bi bi-box-arrow-right"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
    <nav class="visually-hidden" aria-label="Breadcrumb"></nav>
</header>
