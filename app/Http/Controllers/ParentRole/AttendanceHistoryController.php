<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentRole\FilterAttendanceHistoryRequest;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AttendanceHistoryController extends Controller
{
    public function index(FilterAttendanceHistoryRequest $request)
    {
        $parent = Auth::user()?->parentProfile;
        abort_if(! $parent, 403, 'Profil orang tua tidak ditemukan.');

        $children = $parent->athletes()->with(['user'])->orderByDesc('id')->get();
        $child = $children->firstWhere('id', (int) $request->validated('athlete_id')) ?? $children->first();

        if ($request->ajax()) {
            $query = Attendance::query()
                ->with(['session.location'])
                ->leftJoin('training_sessions as s', 's.id', '=', 'attendances.training_session_id')
                ->when($child, fn($q) => $q->where('athlete_id', $child->id))
                ->select('attendances.*');

            $from = $request->validated('from_date');
            $to = $request->validated('to_date');
            $status = $request->validated('status');

            if ($from) {
                $query->whereHas('session', fn($q) => $q->whereDate('start_at', '>=', $from));
            }
            if ($to) {
                $query->whereHas('session', fn($q) => $q->whereDate('start_at', '<=', $to));
            }
            if ($status) {
                $query->where('status', $status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('tanggal_waktu', function (Attendance $a) {
                    $s = $a->session;
                    $start = $s?->start_at?->format('d M Y H:i');
                    $end = $s?->end_at ? $s->end_at->format('H:i') : null;
                    return e($start . ($end ? ' - ' . $end : ''));
                })
                ->addColumn('judul', fn(Attendance $a) => e($a->session?->title ?? '-'))
                ->addColumn('lokasi', fn(Attendance $a) => e($a->session?->location?->name ?? '-'))
                ->editColumn('status', function (Attendance $a) {
                    $map = [
                        'hadir' => 'Hadir',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'absen' => 'Absen',
                    ];
                    return e($map[$a->status] ?? ucfirst($a->status));
                })
                ->editColumn('remarks', fn(Attendance $a) => e($a->remarks ?? '—'))
                ->orderColumn('session.title', function ($q, $order) {
                    $q->orderBy('s.title', $order);
                })
                ->orderColumn('session.start_at', function ($q, $order) {
                    $q->orderBy('s.start_at', $order);
                })
                ->orderColumn('status', 'attendances.status $1')
                ->make(true);
        }

        return view('parent.attendances.index', [
            'children' => $children,
            'selectedChild' => $child,
        ]);
    }
}
