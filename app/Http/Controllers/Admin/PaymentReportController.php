<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentReportRequest;
use App\Services\Admin\PaymentReportService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Dompdf\Dompdf;
use Dompdf\Options;

class PaymentReportController extends Controller
{
    public function __construct(private PaymentReportService $service) {}

    public function index(PaymentReportRequest $request)
    {
        $year = (int) ($request->input('year') ?: now()->year);
        $month = (int) ($request->input('month') ?: now()->month);

        if ($request->ajax()) {
            $query = $this->service->queryByPeriod($year, $month);
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete', fn($d) => e(optional($d->athlete?->user)->name ?? '—'))
                ->addColumn('period', fn($d) => sprintf('%02d/%d', $d->month, $d->year))
                ->addColumn('amount', fn($d) => number_format($d->amount, 0, ',', '.'))
                ->addColumn('total_paid', fn($d) => number_format((int)($d->total_paid ?? 0), 0, ',', '.'))
                ->addColumn('last_paid_at', fn($d) => $d->last_paid_at ? \Illuminate\Support\Carbon::parse($d->last_paid_at)->format('d/m/Y H:i') : '—')
                ->editColumn('status', function ($d) {
                    $label = $d->status === 'lunas' ? 'Lunas' : 'Belum Lunas';
                    $cls = $d->status === 'lunas' ? 'bg-success' : 'bg-warning text-dark';
                    return '<span class="badge ' . $cls . '">' . e($label) . '</span>';
                })
                ->rawColumns(['status'])
                ->make(true);
        }

        return view('admin.reports.payments.index', compact('year', 'month'));
    }

    public function pdf(PaymentReportRequest $request)
    {
        $year = (int) ($request->input('year') ?: now()->year);
        $month = (int) ($request->input('month') ?: now()->month);
        $data = $this->service->queryByPeriod($year, $month)->get();

        $html = view('admin.reports.payments.pdf', [
            'rows' => $data,
            'year' => $year,
            'month' => $month,
        ])->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = sprintf('laporan-pembayaran-%d-%02d.pdf', $year, $month);
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }
}
