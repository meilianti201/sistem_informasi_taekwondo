<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Models\{ParentProfile, TrainingSession};
use Illuminate\Support\Facades\Auth;

class ParentDashboardController extends Controller
{
    public function __invoke()
    {
        $parent = ParentProfile::where('user_id', Auth::id())->with('athletes')->first();
        $child = $parent?->athletes?->first();
        $nextSessions = collect();
        if ($child && $child->coach_id) {
            $nextSessions = TrainingSession::where('coach_id', $child->coach_id)
                ->where('start_at', '>=', now())
                ->orderBy('start_at')
                ->limit(3)
                ->get();
        }
        return view('parent.dashboard', compact('parent', 'child', 'nextSessions'));
    }
}
