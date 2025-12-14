<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMembershipFeeRequest;
use App\Http\Requests\Admin\UpdateMembershipFeeRequest;
use App\Models\MembershipFee;
use App\Services\Admin\MembershipFeeManagementService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MembershipFeeController extends Controller
{
    public function __construct(private MembershipFeeManagementService $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = MembershipFee::query();
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('period', function (MembershipFee $f) {
                    $from = optional($f->effective_from)->format('d M Y');
                    $to = optional($f->effective_to)->format('d M Y') ?: 'Berlaku';
                    return e($from . ' - ' . $to);
                })
                ->editColumn('amount', fn(MembershipFee $f) => 'Rp ' . number_format($f->amount, 0, ',', '.'))
                ->editColumn('notes', fn(MembershipFee $f) => e($f->notes ?? '-'))
                ->addColumn('actions', function (MembershipFee $f) {
                    $editUrl = route('admin.fees.edit', $f);
                    return view('admin.fees.partials.actions', compact('f', 'editUrl'))->render();
                })
                ->orderColumn('period', 'effective_from $1')
                ->orderColumn('effective_from', 'effective_from $1')
                ->orderColumn('amount', 'amount $1')
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.fees.index');
    }

    public function create()
    {
        return view('admin.fees.create');
    }

    public function store(StoreMembershipFeeRequest $request)
    {
        $fee = $this->service->create($request->validated());
        $this->service->syncCurrentMonthDuesForActiveFee($fee);
        return redirect()->route('admin.fees.index')->with('success', 'Nominal iuran baru berhasil ditetapkan.');
    }

    public function edit(MembershipFee $fee)
    {
        return view('admin.fees.edit', compact('fee'));
    }

    public function update(UpdateMembershipFeeRequest $request, MembershipFee $fee)
    {
        $fee = $this->service->update($fee, $request->validated());
        $this->service->syncCurrentMonthDuesForActiveFee($fee);
        return redirect()->route('admin.fees.index')->with('success', 'Konfigurasi iuran berhasil diperbarui.');
    }
}
