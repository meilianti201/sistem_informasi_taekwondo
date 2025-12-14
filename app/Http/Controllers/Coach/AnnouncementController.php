<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coach\StoreAnnouncementRequest;
use App\Http\Requests\Coach\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Services\Coach\AnnouncementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function __construct(private AnnouncementService $service) {}

    public function index(Request $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(! $coach, 403, 'Profil pelatih tidak ditemukan.');

        if ($request->ajax()) {
            $query = Announcement::query()
                ->where('coach_id', $coach->id)
                ->orderByDesc('published_at')
                ->orderByDesc('created_at');

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('title', fn(Announcement $a) => e($a->title))
                ->addColumn('dipublikasikan', fn(Announcement $a) => $a->published_at?->format('d M Y H:i') ?? '-')
                ->addColumn('actions', function (Announcement $a) {
                    $editUrl = route('coach.announcements.edit', $a);
                    $deleteUrl = route('coach.announcements.destroy', $a);
                    return view('coach.announcements.partials.actions', compact('a', 'editUrl', 'deleteUrl'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('coach.announcements.index');
    }

    public function create()
    {
        return view('coach.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request)
    {
        $coach = Auth::user()?->coach;
        abort_if(! $coach, 403, 'Profil pelatih tidak ditemukan.');

        $this->service->createForCoach($coach, $request->validated());

        return redirect()->route('coach.announcements.index')->with('success', 'Pengumuman berhasil dibuat dan dikirim.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorizeOwnership($announcement);
        return view('coach.announcements.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement)
    {
        $this->authorizeOwnership($announcement);
        $this->service->update($announcement, $request->validated());
        return redirect()->route('coach.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Request $request, Announcement $announcement)
    {
        $this->authorizeOwnership($announcement);
        $this->service->delete($announcement);
        return redirect()->route('coach.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function authorizeOwnership(Announcement $announcement): void
    {
        $coach = Auth::user()?->coach;
        abort_if(! $coach, 403, 'Profil pelatih tidak ditemukan.');
        abort_unless($announcement->coach_id === $coach->id, 403, 'Anda tidak berhak mengakses pengumuman ini.');
    }
}
