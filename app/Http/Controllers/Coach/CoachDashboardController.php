<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\{Coach, TrainingSession};
use Illuminate\Support\Facades\Auth;

class CoachDashboardController extends Controller
{
    public function __invoke()
    {
        $coach = Coach::where('user_id', Auth::id())->first();
        $nextSessions = collect();
        if ($coach) {
            $nextSessions = TrainingSession::where('coach_id', $coach->id)
                ->where('start_at', '>=', now())
                ->orderBy('start_at')
                ->limit(3)
                ->get();
        }
        return view('coach.dashboard', compact('coach', 'nextSessions'));
    }
}
