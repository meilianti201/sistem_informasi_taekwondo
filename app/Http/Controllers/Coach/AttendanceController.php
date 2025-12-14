<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coach\SaveAttendanceRequest;
use App\Models\Attendance;
use App\Models\Athlete;
use App\Models\TrainingSession;
use App\Services\Coach\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceService $service) {}

    public function index(Request $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');

        if ($request->ajax()) {
            $totalAthletes = Athlete::where('coach_id', $coach->id)->count();

            $query = TrainingSession::with(['location'])
                ->withCount('attendances')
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
                ->addColumn('progres', function (TrainingSession $s) use ($totalAthletes) {
                    $total = $totalAthletes ?: 0;
                    $done = (int) ($s->attendances_count ?? 0);
                    return e($done . ' / ' . $total);
                })
                ->addColumn('actions', function (TrainingSession $s) {
                    $manageUrl = route('coach.attendances.edit', $s);
                    return view('coach.attendances.partials.actions', compact('s', 'manageUrl'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('coach.attendances.index');
    }

    public function edit(TrainingSession $session)
    {
        $this->authorizeOwnership($session);

        $coach = Auth::user()->coach;
        $athletes = Athlete::where('coach_id', $coach->id)
            ->with('user:id,name')
            ->orderBy(
                DB::raw('(SELECT name FROM users WHERE users.id = athletes.user_id)')
            )
            ->get(['id', 'user_id']);

        $existing = Attendance::where('training_session_id', $session->id)
            ->whereIn('athlete_id', $athletes->pluck('id'))
            ->get()
            ->keyBy('athlete_id');

        $statuses = [
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'absen' => 'Absen',
        ];

        return view('coach.attendances.manage', [
            'session' => $session,
            'athletes' => $athletes,
            'existing' => $existing,
            'statuses' => $statuses,
        ]);
    }

    public function update(SaveAttendanceRequest $request, TrainingSession $session)
    {
        $this->authorizeOwnership($session);

        $coach = Auth::user()->coach;
        $validated = $request->validated();
        $records = $validated['records'] ?? [];

        $this->service->upsertForSession($session, $coach, $records);

        return redirect()
            ->route('coach.attendances.edit', $session)
            ->with('success', 'Kehadiran atlet berhasil disimpan.');
    }

    private function authorizeOwnership(TrainingSession $session): void
    {
        $coach = Auth::user()->coach;
        abort_if(!$coach, 403, 'Profil pelatih tidak ditemukan.');
        abort_unless($session->coach_id === $coach->id, 403, 'Anda tidak berhak mengakses jadwal ini.');
    }
}
