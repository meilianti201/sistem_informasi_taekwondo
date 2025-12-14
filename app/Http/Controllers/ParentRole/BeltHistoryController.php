<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentRole\FilterBeltHistoryRequest;
use App\Models\BeltProgression;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BeltHistoryController extends Controller
{
    public function index(FilterBeltHistoryRequest $request)
    {
        $parent = Auth::user()?->parentProfile;
        abort_if(! $parent, 403, 'Profil orang tua tidak ditemukan.');

        $children = $parent->athletes()->with(['user'])->orderByDesc('id')->get();
        $child = $children->firstWhere('id', (int) $request->validated('athlete_id')) ?? $children->first();

        if ($request->ajax()) {
            $query = BeltProgression::query()
                ->with(['fromBelt:id,name,level_order', 'toBelt:id,name,level_order', 'approver.user:id,name'])
                ->when($child, fn($q) => $q->where('athlete_id', $child->id));

            $from = $request->validated('from_date');
            $to = $request->validated('to_date');
            if ($from) {
                $query->whereDate('exam_date', '>=', $from);
            }
            if ($to) {
                $query->whereDate('exam_date', '<=', $to);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('from_belt', fn(BeltProgression $p) => e($p->fromBelt?->name ?? '-'))
                ->addColumn('to_belt', fn(BeltProgression $p) => e($p->toBelt?->name ?? '-'))
                ->addColumn('exam_date_fmt', fn(BeltProgression $p) => e(optional($p->exam_date)->format('d M Y') ?? '-'))
                ->addColumn('approved_by_name', fn(BeltProgression $p) => e($p->approver?->user?->name ?? '-'))
                ->orderColumn('exam_date', 'exam_date $1')
                ->make(true);
        }

        return view('parent.belt-progressions.index', [
            'children' => $children,
            'selectedChild' => $child,
        ]);
    }
}
