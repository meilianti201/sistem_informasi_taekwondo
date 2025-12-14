<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentRequest;
use App\Http\Requests\Admin\UpdatePaymentRequest;
use App\Models\{AthleteDue, Payment, Athlete, User};
use App\Services\Admin\PaymentService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = AthleteDue::query()
                ->with(['athlete.user'])
                ->withSum('payments as total_paid', 'paid_amount');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete', function (AthleteDue $d) {
                    return e(optional($d->athlete?->user)->name ?? '—');
                })
                ->addColumn('period', function (AthleteDue $d) {
                    return sprintf('%02d/%d', $d->month, $d->year);
                })
                ->addColumn('amount', fn(AthleteDue $d) => number_format($d->amount, 0, ',', '.'))
                ->addColumn('total_paid', fn(AthleteDue $d) => number_format((int)($d->total_paid ?? 0), 0, ',', '.'))
                ->editColumn('status', function (AthleteDue $d) {
                    $label = $d->status === 'lunas' ? 'Lunas' : 'Belum Lunas';
                    $cls = $d->status === 'lunas' ? 'bg-success' : 'bg-warning text-dark';
                    return '<span class="badge ' . $cls . '">' . e($label) . '</span>';
                })
                ->addColumn('actions', function (AthleteDue $d) {
                    $createUrl = route('admin.payments.create', ['due' => $d->id]);
                    $historyUrl = route('admin.payments.history', ['due' => $d->id]);
                    return view('admin.payments.partials.actions', compact('d', 'createUrl', 'historyUrl'))->render();
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.payments.index');
    }

    public function create(Request $request)
    {
        $dueId = (int) $request->get('due');
        $due = AthleteDue::with(['athlete.user'])->findOrFail($dueId);
        return view('admin.payments.create', compact('due'));
    }

    public function store(StorePaymentRequest $request)
    {
        $this->service->store($request->validated(), $request->user()->id);
        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function history(Request $request, AthleteDue $due)
    {
        if ($request->ajax()) {
            $query = $due->payments()->with(['recorder']);

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('paid_amount', fn(Payment $p) => number_format($p->paid_amount, 0, ',', '.'))
                ->editColumn('paid_at', fn(Payment $p) => optional($p->paid_at)->format('d/m/Y H:i'))
                ->addColumn('recorder_name', fn(Payment $p) => e(optional($p->recorder)->name ?? '—'))
                ->addColumn('actions', function (Payment $p) use ($due) {
                    $editUrl = route('admin.payments.edit', [$due, $p]);
                    return view('admin.payments.partials.payment_actions', compact('p', 'editUrl'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('admin.payments.history', compact('due'));
    }

    public function edit(AthleteDue $due, Payment $payment)
    {
        abort_unless($payment->athlete_due_id === $due->id, 404);
        return view('admin.payments.edit', compact('due', 'payment'));
    }

    public function update(UpdatePaymentRequest $request, AthleteDue $due, Payment $payment)
    {
        abort_unless($payment->athlete_due_id === $due->id, 404);
        $this->service->update($payment, $request->validated());
        return redirect()->route('admin.payments.history', $due)->with('success', 'Pembayaran berhasil diperbarui.');
    }
}
