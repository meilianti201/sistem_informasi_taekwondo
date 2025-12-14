<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Coach, Athlete, ParentProfile, AthleteDue};
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'pelatih' => Coach::count(),
            'atlet' => Athlete::count(),
            'orang_tua' => ParentProfile::count(),
        ];

        $now = Carbon::now();
        $year = (int)$now->format('Y');
        $month = (int)$now->format('n');
        $lunas = AthleteDue::where(['year' => $year, 'month' => $month, 'status' => 'lunas'])->count();
        $belum = AthleteDue::where(['year' => $year, 'month' => $month, 'status' => 'belum_lunas'])->count();

        return view('admin.dashboard', [
            'stats' => $stats,
            'dues' => ['lunas' => $lunas, 'belum_lunas' => $belum, 'bulan' => $now->translatedFormat('F Y')],
        ]);
    }
}
