<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignCoachRequest;
use App\Models\{Athlete, Coach};
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AthleteCoachRelationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Athlete::with(['user', 'coach.user'])->select('athletes.*');
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete', fn($a) => e($a->user->name))
                ->addColumn('coach', fn($a) => e($a->coach?->user?->name ?? '-'))
                ->addColumn('actions', function ($a) {
                    $editUrl = route('admin.relations.athlete-coach.edit', $a);
                    return view('admin.relations.athlete_coach.partials.actions', compact('a', 'editUrl'))->render();
                })
                ->orderColumn('user.name', function ($query, $order) {
                    $query->join('users as u1', 'u1.id', '=', 'athletes.user_id')->orderBy('u1.name', $order);
                })
                ->orderColumn('coach.user.name', function ($query, $order) {
                    $query->leftJoin('coaches as c', 'c.id', '=', 'athletes.coach_id')
                        ->leftJoin('users as u2', 'u2.id', '=', 'c.user_id')
                        ->orderBy('u2.name', $order);
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        $coaches = Coach::with('user')->orderByRaw('id desc')->get();
        return view('admin.relations.athlete_coach.index', compact('coaches'));
    }

    public function edit(Athlete $athlete)
    {
        $coaches = Coach::with('user')->get();
        return view('admin.relations.athlete_coach.edit', compact('athlete', 'coaches'));
    }

    public function update(AssignCoachRequest $request, Athlete $athlete)
    {
        $athlete->update(['coach_id' => $request->validated()['coach_id'] ?? null]);
        return redirect()->route('admin.relations.athlete-coach.index')->with('success', 'Relasi pelatih berhasil diperbarui.');
    }
}
