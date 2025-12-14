@php
    $role = auth()->user()->role ?? null;
    $currentTitle = request('title');
    $isActive = function ($patterns) {
        return request()->routeIs(...(array) $patterns) ? 'active' : '';
    };
    $isPlaceholderActive = function (string $title) use ($currentTitle) {
        return request()->routeIs('placeholder') && $currentTitle === $title ? 'active' : '';
    };
@endphp

<aside class="offcanvas offcanvas-lg offcanvas-start bg-light border-end" tabindex="-1" id="sidebarOffcanvas"
    aria-labelledby="sidebarLabel" role="complementary">
    <div class="offcanvas-header d-flex d-lg-none align-items-center">
        <h5 class="offcanvas-title mb-0" id="sidebarLabel">Menu</h5>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="sidebar-topbar d-none d-lg-flex align-items-center justify-content-between px-3 py-2 border-bottom">
        <div class="sidebar-topbar-title fw-semibold small text-muted">Menu</div>
        <button id="sidebarCollapseBtn" class="btn btn-outline sidebar-toggle" type="button"
            aria-label="Toggle Sidebar" title="Buka/Tutup Menu">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column">
        <nav class="nav flex-column py-3" aria-label="Sidebar">
            @if ($role === 'admin')
                <div class="px-3 text-uppercase text-muted small">Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link px-3 {{ $isActive('admin.dashboard') }}"
                    title="Dashboard"><i class="bi bi-speedometer2 me-2"></i><span class="label">Dashboard</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Manajemen Pengguna</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link px-3 {{ $isActive('admin.users.*') }}"
                    title="Kelola Akun Pengguna"><i class="bi bi-people me-2"></i><span class="label">Kelola Akun
                        Pengguna</span></a>
                <a href="{{ route('admin.relations.athlete-coach.index') }}"
                    class="nav-link px-3 {{ $isActive('admin.relations.athlete-coach.*') }}"
                    title="Tetapkan Relasi Atlet-Pelatih">
                    <i class="bi bi-diagram-3 me-2"></i><span class="label">Relasi Atlet-Pelatih</span>
                </a>
                <a href="{{ route('admin.relations.parent-athlete.index') }}"
                    class="nav-link px-3 {{ $isActive('admin.relations.parent-athlete.*') }}"
                    title="Tautkan Akun Orang Tua ke Atlet">
                    <i class="bi bi-people me-2"></i><span class="label">Tautkan Orang Tua - Atlet</span>
                </a>
                <div class="px-3 text-uppercase text-muted small mt-3">Master Data</div>
                <a href="{{ route('admin.belts.index') }}" class="nav-link px-3 {{ $isActive('admin.belts.*') }}"
                    title="Data Tingkatan Sabuk"><i class="bi bi-award me-2"></i><span class="label">Data Tingkatan
                        Sabuk</span></a>
                <a href="{{ route('admin.locations.index') }}"
                    class="nav-link px-3 {{ $isActive('admin.locations.*') }}" title="Data Lokasi Latihan"><i
                        class="bi bi-geo-alt me-2"></i><span class="label">Data Lokasi
                        Latihan</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Keuangan</div>
                <a href="{{ route('admin.fees.index') }}" class="nav-link px-3 {{ $isActive('admin.fees.*') }}"
                    title="Konfigurasi Nominal Iuran"><i class="bi bi-cash-coin me-2"></i><span
                        class="label">Konfigurasi Nominal Iuran</span></a>
                <a href="{{ route('admin.payments.index') }}"
                    class="nav-link px-3 {{ $isActive('admin.payments.*') }}" title="Pembayaran Iuran"><i
                        class="bi bi-journal-check me-2"></i><span class="label">Pembayaran
                        Iuran</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Pelaporan</div>
                <a href="{{ route('admin.reports.payments.index') }}"
                    class="nav-link px-3 {{ $isActive('admin.reports.payments.*') }}"
                    title="Laporan Pembayaran Iuran"><i class="bi bi-printer me-2"></i><span class="label">Laporan
                        Pembayaran Iuran</span></a>
                <a href="{{ route('admin.reports.athlete-progress.index') }}"
                    class="nav-link px-3 {{ $isActive('admin.reports.athlete-progress.*') }}"
                    title="Laporan Perkembangan Atlet"><i class="bi bi-graph-up-arrow me-2"></i><span
                        class="label">Laporan Perkembangan Atlet</span></a>
            @elseif ($role === 'pelatih')
                <div class="px-3 text-uppercase text-muted small">Pelatih</div>
                <a href="{{ route('coach.dashboard') }}" class="nav-link px-3 {{ $isActive('coach.dashboard') }}"
                    title="Dashboard"><i class="bi bi-speedometer2 me-2"></i><span class="label">Dashboard</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Manajemen Latihan</div>
                <a href="{{ route('coach.sessions.index') }}"
                    class="nav-link px-3 {{ $isActive('coach.sessions.*') }}" title="Kelola Jadwal Latihan"><i
                        class="bi bi-calendar-event me-2"></i><span class="label">Kelola
                        Jadwal Latihan</span></a>
                <a href="{{ route('coach.attendances.index') }}"
                    class="nav-link px-3 {{ $isActive('coach.attendances.*') }}" title="Kelola Kehadiran Atlet"><i
                        class="bi bi-clipboard-check me-2"></i><span class="label">Kelola
                        Kehadiran Atlet</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Perkembangan Atlet</div>
                <a href="{{ route('coach.belt-progressions.index') }}"
                    class="nav-link px-3 {{ $isActive('coach.belt-progressions.*') }}" title="Input Kenaikan Sabuk"><i
                        class="bi bi-chevron-bar-up me-2"></i><span class="label">Input
                        Kenaikan Sabuk</span></a>
                <a href="{{ route('coach.achievements.index') }}"
                    class="nav-link px-3 {{ $isActive('coach.achievements.*') }}" title="Input Prestasi Atlet"><i
                        class="bi bi-trophy me-2"></i><span class="label">Input Prestasi
                        Atlet</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Komunikasi</div>
                <a href="{{ route('coach.announcements.index') }}"
                    class="nav-link px-3 {{ $isActive('coach.announcements.*') }}" title="Pengumuman"><i
                        class="bi bi-megaphone me-2"></i><span class="label">Pengumuman</span></a>
            @elseif ($role === 'atlet')
                <div class="px-3 text-uppercase text-muted small">Atlet</div>
                <a href="{{ route('athlete.dashboard') }}"
                    class="nav-link px-3 {{ $isActive('athlete.dashboard') }}" title="Dashboard"><i
                        class="bi bi-speedometer2 me-2"></i><span class="label">Dashboard</span></a>
                <a href="{{ route('athlete.sessions.index') }}"
                    class="nav-link px-3 {{ $isActive('athlete.sessions.*') }}" title="Jadwal Latihan"><i
                        class="bi bi-calendar-event me-2"></i><span class="label">Jadwal
                        Latihan</span></a>
                <a href="{{ route('athlete.belt-progressions.index') }}"
                    class="nav-link px-3 {{ $isActive('athlete.belt-progressions.*') }}"
                    title="Riwayat Kenaikan Sabuk"><i class="bi bi-award me-2"></i><span class="label">Riwayat
                        Kenaikan Sabuk</span></a>
                <a href="{{ route('athlete.achievements.index') }}"
                    class="nav-link px-3 {{ $isActive('athlete.achievements.*') }}" title="Riwayat Prestasi"><i
                        class="bi bi-trophy me-2"></i><span class="label">Riwayat
                        Prestasi</span></a>
                <a href="{{ route('athlete.attendances.index') }}"
                    class="nav-link px-3 {{ $isActive('athlete.attendances.*') }}" title="Riwayat Kehadiran"><i
                        class="bi bi-clipboard-data me-2"></i><span class="label">Riwayat
                        Kehadiran</span></a>
                <a href="{{ route('athlete.payments.index') }}"
                    class="nav-link px-3 {{ $isActive('athlete.payments.*') }}" title="Status Iuran"><i
                        class="bi bi-cash-coin me-2"></i><span class="label">Status
                        Iuran</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Komunikasi</div>
                <a href="{{ route('athlete.announcements.index') }}"
                    class="nav-link px-3 {{ $isActive('athlete.announcements.*') }}" title="Pengumuman"><i
                        class="bi bi-megaphone me-2"></i><span class="label">Pengumuman</span></a>
            @elseif ($role === 'orang_tua')
                <div class="px-3 text-uppercase text-muted small">Orang Tua</div>
                <a href="{{ route('parent.dashboard') }}" class="nav-link px-3 {{ $isActive('parent.dashboard') }}"
                    title="Dashboard Anak"><i class="bi bi-speedometer2 me-2"></i><span class="label">Dashboard
                        Anak</span></a>
                <a href="{{ route('parent.sessions.index') }}"
                    class="nav-link px-3 {{ $isActive('parent.sessions.*') }}" title="Jadwal Latihan Anak"><i
                        class="bi bi-calendar-event me-2"></i><span class="label">Jadwal
                        Latihan Anak</span></a>
                <a href="{{ route('parent.belt-progressions.index') }}"
                    class="nav-link px-3 {{ $isActive('parent.belt-progressions.*') }}"
                    title="Riwayat Kenaikan Sabuk Anak"><i class="bi bi-award me-2"></i><span class="label">Riwayat
                        Kenaikan Sabuk Anak</span></a>
                <a href="{{ route('parent.achievements.index') }}"
                    class="nav-link px-3 {{ $isActive('parent.achievements.*') }}" title="Riwayat Prestasi Anak"><i
                        class="bi bi-trophy me-2"></i><span class="label">Riwayat
                        Prestasi Anak</span></a>
                <a href="{{ route('parent.attendances.index') }}"
                    class="nav-link px-3 {{ $isActive('parent.attendances.*') }}" title="Riwayat Kehadiran Anak"><i
                        class="bi bi-clipboard-data me-2"></i><span class="label">Riwayat Kehadiran Anak</span></a>
                <a href="{{ route('parent.payments.index') }}"
                    class="nav-link px-3 {{ $isActive('parent.payments.*') }}" title="Status Iuran Anak"><i
                        class="bi bi-cash-coin me-2"></i><span class="label">Status Iuran
                        Anak</span></a>
                <div class="px-3 text-uppercase text-muted small mt-3">Komunikasi</div>
                <a href="{{ route('parent.announcements.index') }}"
                    class="nav-link px-3 {{ $isActive('parent.announcements.*') }}" title="Pengumuman"><i
                        class="bi bi-megaphone me-2"></i><span class="label">Pengumuman</span></a>
            @endif
        </nav>
    </div>
</aside>

@push('script')
    <script>
        document.querySelectorAll('#sidebarOffcanvas a.nav-link').forEach(a => {
            a.addEventListener('click', () => {
                const el = document.getElementById('sidebarOffcanvas');
                if (el && window.bootstrap) {
                    const off = bootstrap.Offcanvas.getInstance(el);
                    if (off) off.hide();
                }
            });
        });
        const y = document.getElementById('sidebarYear');
        if (y) y.textContent = new Date().getFullYear();
    </script>
@endpush
