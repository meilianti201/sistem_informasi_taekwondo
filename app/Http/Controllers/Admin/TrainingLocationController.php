<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTrainingLocationRequest;
use App\Http\Requests\Admin\UpdateTrainingLocationRequest;
use App\Models\TrainingLocation;
use App\Services\Admin\TrainingLocationManagementService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TrainingLocationController extends Controller
{
    public function __construct(private TrainingLocationManagementService $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = TrainingLocation::query();
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('name', fn(TrainingLocation $l) => e($l->name))
                ->editColumn('address', fn(TrainingLocation $l) => e($l->address))
                ->editColumn('city', fn(TrainingLocation $l) => e($l->city))
                ->addColumn('actions', function (TrainingLocation $l) {
                    $editUrl = route('admin.locations.edit', $l);
                    $deleteUrl = route('admin.locations.destroy', $l);
                    return view('admin.training-locations.partials.actions', compact('l', 'editUrl', 'deleteUrl'))->render();
                })
                ->orderColumn('name', 'name $1')
                ->orderColumn('city', 'city $1')
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.training-locations.index');
    }

    public function create()
    {
        return view('admin.training-locations.create');
    }

    public function store(StoreTrainingLocationRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.locations.index')->with('success', 'Lokasi latihan berhasil ditambahkan.');
    }

    public function edit(TrainingLocation $location)
    {
        return view('admin.training-locations.edit', compact('location'));
    }

    public function update(UpdateTrainingLocationRequest $request, TrainingLocation $location)
    {
        $this->service->update($location, $request->validated());
        return redirect()->route('admin.locations.index')->with('success', 'Lokasi latihan berhasil diperbarui.');
    }

    public function destroy(Request $request, TrainingLocation $location)
    {
        $deleted = $this->service->delete($location);
        if (! $deleted) {
            return back()->with('error', 'Tidak dapat menghapus lokasi karena digunakan pada jadwal latihan.');
        }

        return redirect()->route('admin.locations.index')->with('success', 'Lokasi latihan berhasil dihapus.');
    }
}
