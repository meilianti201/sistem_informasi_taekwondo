<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coach\StoreAchievementRequest;
use App\Http\Requests\Coach\UpdateAchievementRequest;
use App\Models\Achievement;
use App\Models\Athlete;
use App\Services\Coach\AchievementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AchievementController extends Controller
{
    public function __construct(private AchievementService $service) {}

    public function index(Request $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        if ($request->ajax()) {
            $query = Achievement::query()
                ->with(['athlete.user:id,name'])
                ->whereHas('athlete', function ($q) use ($coach) {
                    $q->where('coach_id', $coach->id);
                })
                ->orderByDesc('event_date')
                ->orderByDesc('id');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete_name', fn(Achievement $a) => e($a->athlete?->user?->name ?? '-'))
                ->editColumn('event_name', fn(Achievement $a) => e($a->event_name))
                ->addColumn('event_date_fmt', fn(Achievement $a) => e(optional($a->event_date)->format('d M Y') ?? '-'))
                ->addColumn('medal_fmt', function (Achievement $a) {
                    return e($a->medal ? ucfirst($a->medal) : '-');
                })
                ->editColumn('category', fn(Achievement $a) => e($a->category ?? '-'))
                ->addColumn('actions', function (Achievement $a) {
                    $editUrl = route('coach.achievements.edit', $a);
                    return view('coach.achievements.partials.actions', compact('a', 'editUrl'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('coach.achievements.index');
    }

    public function create()
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        $athletes = Athlete::where('coach_id', $coach->id)
            ->with(['user:id,name'])
            ->orderBy(
                DB::raw('(SELECT name FROM users WHERE users.id = athletes.user_id)')
            )
            ->get(['id', 'user_id']);

        return view('coach.achievements.create', compact('athletes'));
    }

    public function store(StoreAchievementRequest $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        $this->service->createForCoach($coach, $request->validated());

        return redirect()->route('coach.achievements.index')->with('success', 'Prestasi berhasil disimpan.');
    }

    public function edit(Achievement $achievement)
    {
        $this->authorizeOwnership($achievement);
        return view('coach.achievements.edit', [
            'achievement' => $achievement->load(['athlete.user'])
        ]);
    }

    public function update(UpdateAchievementRequest $request, Achievement $achievement)
    {
        $this->authorizeOwnership($achievement);

        $this->service->update($achievement, $request->validated());

        return redirect()->route('coach.achievements.index')->with('success', 'Data prestasi berhasil diperbarui.');
    }

    private function authorizeOwnership(Achievement $achievement): void
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');
        abort_unless($achievement->athlete?->coach_id === $coach->id, 403, 'Anda tidak berhak mengakses data ini.');
    }
}
