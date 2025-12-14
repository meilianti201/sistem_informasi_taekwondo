<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Models\{Athlete, TrainingSession};
use Illuminate\Support\Facades\Auth;

class AthleteDashboardController extends Controller
{
    public function __invoke()
    {
        $athlete = Athlete::where('user_id', Auth::id())->first();
        $nextSessions = collect();
        if ($athlete && $athlete->coach_id) {
            $nextSessions = TrainingSession::where('coach_id', $athlete->coach_id)
                ->where('start_at', '>=', now())
                ->orderBy('start_at')
                ->limit(3)
                ->get();
        }
        return view('athlete.dashboard', compact('athlete', 'nextSessions'));
    }
}
