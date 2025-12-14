<?php

namespace App\Http\Controllers\ParentRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParentRole\FilterPaymentHistoryRequest;
use App\Models\AthleteDue;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PaymentHistoryController extends Controller
{
    public function index(FilterPaymentHistoryRequest $request)
    {
        $parent = Auth::user()?->parentProfile;
        abort_if(! $parent, 403, 'Profil orang tua tidak ditemukan.');

        $children = $parent->athletes()->with(['user'])->orderByDesc('id')->get();
        $child = $children->firstWhere('id', (int) $request->validated('athlete_id')) ?? $children->first();

        $currentDue = null;
        if ($child) {
            $now = Carbon::now();
            $currentDue = AthleteDue::query()
                ->withSum('payments as total_paid', 'paid_amount')
                ->where('athlete_id', $child->id)
                ->where('year', (int) $now->format('Y'))
                ->where('month', (int) $now->format('n'))
                ->first();
        }

        if ($request->ajax()) {
            $query = Payment::query()
                ->with(['due'])
                ->leftJoin('athlete_dues as d', 'd.id', '=', 'payments.athlete_due_id')
                ->when($child, function ($q) use ($child) {
                    $q->whereHas('due', fn($d) => $d->where('athlete_id', $child->id));
                })
                ->select('payments.*');

            $from = $request->validated('from_date');
            $to = $request->validated('to_date');
            if ($from) {
                $query->whereDate('paid_at', '>=', $from);
            }
            if ($to) {
                $query->whereDate('paid_at', '<=', $to);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('period', function (Payment $p) {
                    $d = $p->due;
                    return $d ? sprintf('%02d/%d', $d->month, $d->year) : '—';
                })
                ->editColumn('paid_amount', fn(Payment $p) => number_format($p->paid_amount, 0, ',', '.'))
                ->editColumn('paid_at', fn(Payment $p) => optional($p->paid_at)->format('d/m/Y H:i'))
                ->editColumn('method', fn(Payment $p) => e($p->method ?? '—'))
                ->editColumn('reference', fn(Payment $p) => e($p->reference ?? '—'))
                ->orderColumn('paid_at', 'payments.paid_at $1')
                ->orderColumn('paid_amount', 'payments.paid_amount $1')
                ->orderColumn('method', 'payments.method $1')
                ->orderColumn('reference', 'payments.reference $1')
                ->orderColumn('due.month', function ($q, $order) {
                    $q->orderBy('d.year', $order)->orderBy('d.month', $order);
                })
                ->make(true);
        }

        return view('parent.payments.index', [
            'currentDue' => $currentDue,
            'children' => $children,
            'selectedChild' => $child,
        ]);
    }
}
