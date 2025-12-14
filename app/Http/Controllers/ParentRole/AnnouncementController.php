<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentRole\FilterAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index(FilterAnnouncementRequest $request)
    {
        $parent = Auth::user()?->parentProfile;
        abort_if(! $parent, 403, 'Profil orang tua tidak ditemukan.');

        $children = $parent->athletes()->with(['user'])->orderByDesc('id')->get();

        if ($request->ajax()) {
            $filters = $request->validated();
            $athleteId = $filters['athlete_id'] ?? null;

            $query = Announcement::query()
                ->when($athleteId, function ($q) use ($athleteId) {
                    $q->whereHas('coach', function ($qc) use ($athleteId) {
                        $qc->whereHas('athletes', fn($q) => $q->where('id', $athleteId));
                    });
                });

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

        return view('parent.announcements.index', [
            'children' => $children,
        ]);
    }
}
