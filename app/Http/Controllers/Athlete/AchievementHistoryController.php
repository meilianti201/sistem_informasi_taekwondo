<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Http\Requests\Athlete\FilterAchievementHistoryRequest;
use App\Models\Achievement;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AchievementHistoryController extends Controller
{
    public function index(FilterAchievementHistoryRequest $request)
    {
        $athlete = Auth::user()?->athlete;
        abort_if(! $athlete, 403, 'Profil atlet tidak ditemukan.');

        if ($request->ajax()) {
            $query = Achievement::query()
                ->where('athlete_id', $athlete->id);

            $from = $request->validated('from_date');
            $to = $request->validated('to_date');
            $medal = $request->validated('medal');

            if ($from) {
                $query->whereDate('event_date', '>=', $from);
            }
            if ($to) {
                $query->whereDate('event_date', '<=', $to);
            }
            if ($medal) {
                $query->where('medal', $medal);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('event_name', fn(Achievement $a) => e($a->event_name ?? '-'))
                ->addColumn('event_date_fmt', fn(Achievement $a) => e(optional($a->event_date)->format('d M Y') ?? '-'))
                ->editColumn('category', fn(Achievement $a) => e($a->category ?? '-'))
                ->editColumn('medal', function (Achievement $a) {
                    $label = $a->medal ? ucfirst($a->medal) : '-';
                    return e($label);
                })
                ->editColumn('notes', fn(Achievement $a) => e($a->notes ?? '—'))
                ->orderColumn('event_name', 'event_name $1')
                ->orderColumn('event_date', 'event_date $1')
                ->orderColumn('category', 'category $1')
                ->orderColumn('medal', 'medal $1')
                ->make(true);
        }

        return view('athlete.achievements.index');
    }
}
