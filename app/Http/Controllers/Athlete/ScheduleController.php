<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Http\Requests\Athlete\FilterScheduleRequest;
use App\Models\TrainingLocation;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    public function index(FilterScheduleRequest $request)
    {
        $athlete = Auth::user()?->athlete;
        abort_if(! $athlete, 403, 'Profil atlet tidak ditemukan.');

        if ($request->ajax()) {
            $query = TrainingSession::with(['location'])
                ->where('coach_id', $athlete->coach_id);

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
        return view('athlete.sessions.index', compact('locations'));
    }
}
