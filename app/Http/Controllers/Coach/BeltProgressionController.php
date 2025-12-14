<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coach\StoreBeltProgressionRequest;
use App\Http\Requests\Coach\UpdateBeltProgressionRequest;
use App\Models\Athlete;
use App\Models\Belt;
use App\Models\BeltProgression;
use App\Services\Coach\BeltProgressionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BeltProgressionController extends Controller
{
    public function __construct(private BeltProgressionService $service) {}

    public function index(Request $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        if ($request->ajax()) {
            $query = BeltProgression::query()
                ->with(['athlete.user:id,name', 'fromBelt:id,name,level_order', 'toBelt:id,name,level_order', 'approver.user:id,name'])
                ->whereHas('athlete', function ($q) use ($coach) {
                    $q->where('coach_id', $coach->id);
                })
                ->orderByDesc('exam_date')
                ->orderByDesc('id');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete_name', function (BeltProgression $p) {
                    return e($p->athlete?->user?->name ?? '-');
                })
                ->addColumn('from_belt', fn(BeltProgression $p) => e($p->fromBelt?->name ?? '-'))
                ->addColumn('to_belt', fn(BeltProgression $p) => e($p->toBelt?->name ?? '-'))
                ->addColumn('exam_date_fmt', fn(BeltProgression $p) => e(optional($p->exam_date)->format('d M Y') ?? '-'))
                ->addColumn('approved_by_name', fn(BeltProgression $p) => e($p->approver?->user?->name ?? '-'))
                ->addColumn('actions', function (BeltProgression $p) {
                    $editUrl = route('coach.belt-progressions.edit', $p);
                    return view('coach.belt-progressions.partials.actions', compact('p', 'editUrl'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('coach.belt-progressions.index');
    }

    public function create()
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        $athletes = Athlete::where('coach_id', $coach->id)
            ->with(['user:id,name', 'belt:id,name,level_order'])
            ->orderBy(
                DB::raw('(SELECT name FROM users WHERE users.id = athletes.user_id)')
            )
            ->get(['id', 'user_id', 'current_belt_id']);

        $belts = Belt::orderBy('level_order')->get(['id', 'name', 'level_order']);

        return view('coach.belt-progressions.create', compact('athletes', 'belts'));
    }

    public function store(StoreBeltProgressionRequest $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        $data = $request->validated();
        $this->service->createForCoach($coach, $data);

        return redirect()->route('coach.belt-progressions.index')->with('success', 'Kenaikan sabuk berhasil disimpan.');
    }

    public function edit(BeltProgression $progress)
    {
        $this->authorizeOwnership($progress);

        $belts = Belt::orderBy('level_order')->get(['id', 'name', 'level_order']);

        return view('coach.belt-progressions.edit', [
            'progress' => $progress->load(['athlete.user', 'fromBelt', 'toBelt']),
            'belts' => $belts,
        ]);
    }

    public function update(UpdateBeltProgressionRequest $request, BeltProgression $progress)
    {
        $this->authorizeOwnership($progress);

        $data = $request->validated();
        $this->service->updateForCoach($progress, $data);

        return redirect()->route('coach.belt-progressions.index')->with('success', 'Data kenaikan sabuk berhasil diperbarui.');
    }

    private function authorizeOwnership(BeltProgression $progress): void
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');
        abort_unless($progress->athlete?->coach_id === $coach->id, 403, 'Anda tidak berhak mengakses data ini.');
    }
}
