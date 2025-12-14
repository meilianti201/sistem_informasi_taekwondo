<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentRole\FilterScheduleRequest;
use App\Models\TrainingLocation;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    public function index(FilterScheduleRequest $request)
    {
        $parent = Auth::user()?->parentProfile;
        abort_if(! $parent, 403, 'Profil orang tua tidak ditemukan.');

        $children = $parent->athletes()->with(['user'])->orderByDesc('id')->get();
        $child = $children->firstWhere('id', (int) $request->validated('athlete_id')) ?? $children->first();

        if ($request->ajax()) {
            $query = TrainingSession::with(['location'])
                ->when($child?->coach_id, fn($q) => $q->where('coach_id', $child->coach_id));

            $from = $request->validated('from_date');
            $to = $request->validated('to_date');
            if ($from) {
                $query->whereDate('start_at', '>=', $from);
            }
            if ($to) {
                $query->whereDate('start_at', '<=', $to);
            }

            if ($loc = $request->validated('location_id')) {
                $query->where('location_id', $loc);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('title', fn(TrainingSession $s) => e($s->title ?? '-'))
                ->addColumn('waktu', function (TrainingSession $s) {
                    $start = optional($s->start_at)->format('d M Y H:i');
                    $end = $s->end_at ? $s->end_at->format('d M Y H:i') : null;
                    return e($start . ($end ? ' - ' . $end : ''));
                })
                ->addColumn('lokasi', fn(TrainingSession $s) => e($s->location?->name ?? '-'))
                ->orderColumn('title', 'title $1')
                ->orderColumn('start_at', 'start_at $1')
                ->make(true);
        }

        $locations = TrainingLocation::orderBy('name')->get(['id', 'name']);
        return view('parent.sessions.index', [
            'locations' => $locations,
            'children' => $children,
            'selectedChild' => $child,
        ]);
    }
}
