<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Http\Requests\Athlete\FilterBeltHistoryRequest;
use App\Models\BeltProgression;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BeltHistoryController extends Controller
{
    public function index(FilterBeltHistoryRequest $request)
    {
        $athlete = Auth::user()?->athlete;
        abort_if(! $athlete, 403, 'Profil atlet tidak ditemukan.');

        if ($request->ajax()) {
            $query = BeltProgression::query()
                ->with(['fromBelt:id,name,level_order', 'toBelt:id,name,level_order', 'approver.user:id,name'])
                ->where('athlete_id', $athlete->id);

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

        return view('athlete.belt-progressions.index');
    }
}
