<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Http\Requests\Athlete\FilterAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function index(FilterAnnouncementRequest $request)
    {
        $athlete = Auth::user()?->athlete;
        abort_if(! $athlete, 403, 'Profil atlet tidak ditemukan.');

        if ($request->ajax()) {
            $filters = $request->validated();

            $query = Announcement::query()
                ->where('coach_id', $athlete->coach_id);

            if (! empty($filters['from_date'])) {
                $query->whereDate('published_at', '>=', $filters['from_date']);
            }
            if (! empty($filters['to_date'])) {
                $query->whereDate('published_at', '<=', $filters['to_date']);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('title', fn(Announcement $a) => e($a->title))
                ->addColumn('tanggal', fn(Announcement $a) => $a->published_at?->format('d M Y H:i') ?? '-')
                ->addColumn('isi', fn(Announcement $a) => $a->content)
                ->orderColumn('published_at', 'published_at $1')
                ->rawColumns(['isi'])
                ->make(true);
        }

        return view('athlete.announcements.index');
    }
}
