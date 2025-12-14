<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LinkParentRequest;
use App\Models\{Athlete, ParentProfile};
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ParentAthleteLinkController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Athlete::with(['user', 'parents.user'])->select('athletes.*');
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete', fn($a) => e($a->user->name))
                ->addColumn('parents', function ($a) {
                    $names = $a->parents->map(fn($p) => ($p->user?->name ?? '-') . ($p->pivot?->relation ? ' (' . $p->pivot->relation . ')' : ''));
                    return e($names->implode(', '));
                })
                ->addColumn('actions', function ($a) {
                    $linkUrl = route('admin.relations.parent-athlete.edit', $a);
                    return view('admin.relations.parent_athlete.partials.actions', compact('a', 'linkUrl'))->render();
                })
                ->orderColumn('user.name', function ($query, $order) {
                    $query->join('users as u1', 'u1.id', '=', 'athletes.user_id')->orderBy('u1.name', $order);
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        $parents = ParentProfile::with('user')->orderByRaw('id desc')->get();
        return view('admin.relations.parent_athlete.index', compact('parents'));
    }

    public function edit(Athlete $athlete)
    {
        $parents = ParentProfile::with('user')->get();
        return view('admin.relations.parent_athlete.edit', compact('athlete', 'parents'));
    }

    public function update(LinkParentRequest $request, Athlete $athlete)
    {
        $data = $request->validated();
        $athlete->parents()->syncWithoutDetaching([
            $data['parent_id'] => ['relation' => $data['relation'] ?? null]
        ]);
        return redirect()->route('admin.relations.parent-athlete.index')->with('success', 'Tautan orang tua berhasil diperbarui.');
    }
}
