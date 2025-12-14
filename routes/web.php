<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Coach\CoachDashboardController;
use App\Http\Controllers\Athlete\AthleteDashboardController;
use App\Http\Controllers\ParentRole\ParentDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AthleteCoachRelationController;
use App\Http\Controllers\Admin\ParentAthleteLinkController;
use App\Http\Controllers\Admin\BeltController;
use App\Http\Controllers\Admin\TrainingLocationController;
use App\Http\Controllers\Admin\MembershipFeeController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PaymentReportController;
use App\Http\Controllers\Admin\AthleteProgressReportController;
use App\Http\Controllers\Coach\TrainingSessionController;
use App\Http\Controllers\Coach\AttendanceController;
use App\Http\Controllers\Coach\BeltProgressionController;
use App\Http\Controllers\Coach\AnnouncementController;
use App\Models\Athlete;
use App\Models\TrainingLocation;
use App\Models\Coach;
use App\Models\Achievement;

Route::get('/', function () {
    $stats = [
        'athletes' => Athlete::count(),
        'locations' => TrainingLocation::count(),
        'coaches' => Coach::count(),
        'achievements' => Achievement::count(),
    ];

    return view('index', compact('stats'));
})->name('root');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])
        ->name('register.attempt');
    Route::post('/masuk', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // Manajemen Pengguna
        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->except(['show']);
        Route::post('pengguna/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        // Relasi: Atlet
        Route::get('relasi/atlet-pelatih', [AthleteCoachRelationController::class, 'index'])->name('relations.athlete-coach.index');
        Route::get('relasi/atlet-pelatih/{athlete}/edit', [AthleteCoachRelationController::class, 'edit'])->name('relations.athlete-coach.edit');
        Route::put('relasi/atlet-pelatih/{athlete}', [AthleteCoachRelationController::class, 'update'])->name('relations.athlete-coach.update');

        // Relasi: Orang Tua
        Route::get('relasi/orang-tua-atlet', [ParentAthleteLinkController::class, 'index'])->name('relations.parent-athlete.index');
        Route::get('relasi/orang-tua-atlet/{athlete}/edit', [ParentAthleteLinkController::class, 'edit'])->name('relations.parent-athlete.edit');
        Route::put('relasi/orang-tua-atlet/{athlete}', [ParentAthleteLinkController::class, 'update'])->name('relations.parent-athlete.update');

        // Tingkatan Sabuk
        Route::resource('tingkatan-sabuk', BeltController::class)
            ->parameters(['tingkatan-sabuk' => 'belt'])
            ->names('belts')
            ->except(['show']);

        // Lokasi Latihan
        Route::resource('lokasi-latihan', TrainingLocationController::class)
            ->parameters(['lokasi-latihan' => 'location'])
            ->names('locations')
            ->except(['show']);

        // Konfigurasi Nominal Iuran
        Route::resource('konfigurasi-iuran', MembershipFeeController::class)
            ->parameters(['konfigurasi-iuran' => 'fee'])
            ->names('fees')
            ->only(['index', 'create', 'store', 'edit', 'update']);

        // Pencatatan & Verifikasi Pembayaran
        Route::get('pembayaran', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('pembayaran/buat', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('pembayaran', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('pembayaran/{due}/riwayat', [PaymentController::class, 'history'])->name('payments.history');
        Route::get('pembayaran/{due}/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('pembayaran/{due}/{payment}', [PaymentController::class, 'update'])->name('payments.update');

        // Pelaporan
        Route::prefix('pelaporan')->name('reports.')->group(function () {
            // Laporan Pembayaran Iuran
            Route::get('pembayaran-iuran', [PaymentReportController::class, 'index'])->name('payments.index');
            Route::get('pembayaran-iuran/pdf', [PaymentReportController::class, 'pdf'])->name('payments.pdf');

            // Laporan Perkembangan Atlet
            Route::get('perkembangan-atlet', [AthleteProgressReportController::class, 'index'])->name('athlete-progress.index');
            Route::get('perkembangan-atlet/pdf', [AthleteProgressReportController::class, 'pdf'])->name('athlete-progress.pdf');
        });
    });

    // Pelatih
    Route::middleware('role:pelatih')->prefix('pelatih')->name('coach.')->group(function () {
        // Dashboard
        Route::get('/dashboard', CoachDashboardController::class)->name('dashboard');

        // Manajemen Jadwal Latihan
        Route::resource('jadwal-latihan', TrainingSessionController::class)
            ->parameters(['jadwal-latihan' => 'session'])
            ->names('sessions')
            ->except(['show']);

        // Kelola Kehadiran Atlet
        Route::get('kehadiran', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('kehadiran/{session}/kelola', [AttendanceController::class, 'edit'])->name('attendances.edit');
        Route::put('kehadiran/{session}', [AttendanceController::class, 'update'])->name('attendances.update');

        // Manajemen Kenaikan Sabuk
        Route::get('kenaikan-sabuk', [BeltProgressionController::class, 'index'])->name('belt-progressions.index');
        Route::get('kenaikan-sabuk/buat', [BeltProgressionController::class, 'create'])->name('belt-progressions.create');
        Route::post('kenaikan-sabuk', [BeltProgressionController::class, 'store'])->name('belt-progressions.store');
        Route::get('kenaikan-sabuk/{progress}/edit', [BeltProgressionController::class, 'edit'])->name('belt-progressions.edit');
        Route::put('kenaikan-sabuk/{progress}', [BeltProgressionController::class, 'update'])->name('belt-progressions.update');

        // Manajemen Prestasi Atlet
        Route::get('prestasi', [\App\Http\Controllers\Coach\AchievementController::class, 'index'])->name('achievements.index');
        Route::get('prestasi/buat', [\App\Http\Controllers\Coach\AchievementController::class, 'create'])->name('achievements.create');
        Route::post('prestasi', [\App\Http\Controllers\Coach\AchievementController::class, 'store'])->name('achievements.store');
        Route::get('prestasi/{achievement}/edit', [\App\Http\Controllers\Coach\AchievementController::class, 'edit'])->name('achievements.edit');
        Route::put('prestasi/{achievement}', [\App\Http\Controllers\Coach\AchievementController::class, 'update'])->name('achievements.update');

        // Komunikasi: Pengumuman
        Route::resource('pengumuman', AnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements')
            ->except(['show']);
    });

    // Atlet
    Route::middleware('role:atlet')->prefix('atlet')->name('athlete.')->group(function () {
        // Dashboard
        Route::get('/dashboard', AthleteDashboardController::class)->name('dashboard');

        // Lihat Jadwal Latihan
        Route::get('jadwal-latihan', [\App\Http\Controllers\Athlete\ScheduleController::class, 'index'])
            ->name('sessions.index');

        // Lihat Riwayat Kenaikan Sabuk
        Route::get('riwayat-kenaikan-sabuk', [\App\Http\Controllers\Athlete\BeltHistoryController::class, 'index'])
            ->name('belt-progressions.index');

        // Lihat Riwayat Prestasi
        Route::get('riwayat-prestasi', [\App\Http\Controllers\Athlete\AchievementHistoryController::class, 'index'])
            ->name('achievements.index');

        // Lihat Riwayat Kehadiran
        Route::get('riwayat-kehadiran', [\App\Http\Controllers\Athlete\AttendanceHistoryController::class, 'index'])
            ->name('attendances.index');

        // Lihat Status & Riwayat Iuran
        Route::get('status-iuran', [\App\Http\Controllers\Athlete\PaymentHistoryController::class, 'index'])
            ->name('payments.index');

        // Lihat Pengumuman
        Route::get('pengumuman', [\App\Http\Controllers\Athlete\AnnouncementController::class, 'index'])
            ->name('announcements.index');
    });

    // Orang Tua
    Route::middleware('role:orang_tua')->prefix('orang-tua')->name('parent.')->group(function () {
        // Dashboard
        Route::get('/dashboard', ParentDashboardController::class)->name('dashboard');

        // Lihat Jadwal Latihan Anak
        Route::get('jadwal-latihan', [\App\Http\Controllers\ParentRole\ScheduleController::class, 'index'])
            ->name('sessions.index');

        // Lihat Riwayat Kenaikan Sabuk Anak
        Route::get('riwayat-kenaikan-sabuk', [\App\Http\Controllers\ParentRole\BeltHistoryController::class, 'index'])
            ->name('belt-progressions.index');

        // Lihat Riwayat Prestasi Anak
        Route::get('riwayat-prestasi', [\App\Http\Controllers\ParentRole\AchievementHistoryController::class, 'index'])
            ->name('achievements.index');

        // Lihat Riwayat Kehadiran Anak
        Route::get('riwayat-kehadiran', [\App\Http\Controllers\ParentRole\AttendanceHistoryController::class, 'index'])
            ->name('attendances.index');

        // Lihat Status & Riwayat Iuran Anak
        Route::get('status-iuran', [\App\Http\Controllers\ParentRole\PaymentHistoryController::class, 'index'])
            ->name('payments.index');

        // Lihat Pengumuman Anak
        Route::get('pengumuman', [\App\Http\Controllers\ParentRole\AnnouncementController::class, 'index'])
            ->name('announcements.index');
    });

    Route::get('/placeholder', function () {
        $title = request('title', 'Fitur dalam pengembangan');
        return view('placeholder', compact('title'));
    })->name('placeholder');
});
