<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coach\StoreTrainingSessionRequest;
use App\Http\Requests\Coach\UpdateTrainingSessionRequest;
use App\Models\TrainingLocation;
use App\Models\TrainingSession;
use App\Services\Coach\TrainingSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class TrainingSessionController extends Controller
{
    public function __construct(private TrainingSessionService $service) {}

    public static function routes(): void
    {
        \Illuminate\Support\Facades\Route::resource('jadwal-latihan', self::class)
            ->parameters(['jadwal-latihan' => 'session'])
            ->names('sessions')
            ->except(['show']);
    }

    public function index(Request $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(! $coach, 403, 'Profil pelatih tidak ditemukan.');

        if ($request->ajax()) {
            $query = TrainingSession::with(['location'])
                ->where('coach_id', $coach->id)
                ->orderByDesc('start_at');

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('title', fn(TrainingSession $s) => e($s->title ?? '-'))
                ->addColumn('waktu', function (TrainingSession $s) {
                    $start = optional($s->start_at)->format('d M Y H:i');
                    $end = $s->end_at ? $s->end_at->format('d M Y H:i') : null;
                    return e($start . ($end ? ' - ' . $end : ''));
                })
                ->addColumn('lokasi', fn(TrainingSession $s) => e($s->location?->name ?? '-'))
                ->addColumn('actions', function (TrainingSession $s) {
                    $editUrl = route('coach.sessions.edit', $s);
                    $deleteUrl = route('coach.sessions.destroy', $s);
                    return view('coach.sessions.partials.actions', compact('s', 'editUrl', 'deleteUrl'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('coach.sessions.index');
    }

    public function create()
    {
        $locations = TrainingLocation::orderBy('name')->get(['id', 'name']);
        return view('coach.sessions.create', compact('locations'));
    }

    public function store(StoreTrainingSessionRequest $request)
    {
        $coach = Auth::user()->coach;
        abort_if(! $coach, 403, 'Profil pelatih tidak ditemukan.');
        $this->service->createForCoach($coach, $request->validated());
        return redirect()->route('coach.sessions.index')->with('success', 'Jadwal latihan berhasil dibuat.');
    }

    public function edit(TrainingSession $session)
    {
        $this->authorizeOwnership($session);
        $locations = TrainingLocation::orderBy('name')->get(['id', 'name']);
        return view('coach.sessions.edit', compact('session', 'locations'));
    }

    public function update(UpdateTrainingSessionRequest $request, TrainingSession $session)
    {
        $this->authorizeOwnership($session);
        $this->service->update($session, $request->validated());
        return redirect()->route('coach.sessions.index')->with('success', 'Jadwal latihan berhasil diperbarui.');
    }

    public function destroy(Request $request, TrainingSession $session)
    {
        $this->authorizeOwnership($session);
        $deleted = $this->service->delete($session);
        if (! $deleted) {
            return back()->with('error', 'Tidak dapat menghapus jadwal karena sudah memiliki kehadiran.');
        }
        return redirect()->route('coach.sessions.index')->with('success', 'Jadwal latihan berhasil dihapus.');
    }

    private function authorizeOwnership(TrainingSession $session): void
    {
        $coach = Auth::user()->coach;
        abort_if(! $coach, 403, 'Profil pelatih tidak ditemukan.');
        abort_unless($session->coach_id === $coach->id, 403, 'Anda tidak berhak mengakses jadwal ini.');
    }
}
