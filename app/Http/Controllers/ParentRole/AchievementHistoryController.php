<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentRole\FilterAchievementHistoryRequest;
use App\Models\Achievement;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AchievementHistoryController extends Controller
{
    public function index(FilterAchievementHistoryRequest $request)
    {
        $parent = Auth::user()?->parentProfile;
        abort_if(! $parent, 403, 'Profil orang tua tidak ditemukan.');

        $children = $parent->athletes()->with(['user'])->orderByDesc('id')->get();
        $child = $children->firstWhere('id', (int) $request->validated('athlete_id')) ?? $children->first();

        if ($request->ajax()) {
            $query = Achievement::query()
                ->when($child, fn($q) => $q->where('athlete_id', $child->id));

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

        return view('parent.achievements.index', [
            'children' => $children,
            'selectedChild' => $child,
        ]);
    }
}
