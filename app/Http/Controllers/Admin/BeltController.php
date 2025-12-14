<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBeltRequest;
use App\Http\Requests\Admin\UpdateBeltRequest;
use App\Models\Belt;
use App\Services\Admin\BeltManagementService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BeltController extends Controller
{
    public function __construct(private BeltManagementService $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Belt::query();
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('name', fn(Belt $b) => e($b->name))
                ->addColumn('actions', function (Belt $b) {
                    $editUrl = route('admin.belts.edit', $b);
                    $deleteUrl = route('admin.belts.destroy', $b);
                    return view('admin.belts.partials.actions', compact('b', 'editUrl', 'deleteUrl'))->render();
                })
                ->orderColumn('name', 'name $1')
                ->orderColumn('level_order', 'level_order $1')
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.belts.index');
    }

    public function create()
    {
        return view('admin.belts.create');
    }

    public function store(StoreBeltRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.belts.index')->with('success', 'Tingkatan sabuk berhasil ditambahkan.');
    }

    public function edit(Belt $belt)
    {
        return view('admin.belts.edit', compact('belt'));
    }

    public function update(UpdateBeltRequest $request, Belt $belt)
    {
        $this->service->update($belt, $request->validated());
        return redirect()->route('admin.belts.index')->with('success', 'Tingkatan sabuk berhasil diperbarui.');
    }

    public function destroy(Request $request, Belt $belt)
    {
        $deleted = $this->service->delete($belt);
        if (! $deleted) {
            return back()->with('error', 'Tidak dapat menghapus tingkatan sabuk karena sedang digunakan oleh atlet.');
        }

        return redirect()->route('admin.belts.index')->with('success', 'Tingkatan sabuk berhasil dihapus.');
    }
}
