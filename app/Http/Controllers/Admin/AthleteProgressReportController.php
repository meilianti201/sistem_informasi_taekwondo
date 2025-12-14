<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AthleteProgressReportRequest;
use App\Services\Admin\AthleteProgressReportService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class AthleteProgressReportController extends Controller
{
    public function __construct(private AthleteProgressReportService $service) {}

    public function index(AthleteProgressReportRequest $request)
    {
        $athleteId = $request->integer('athlete_id');
        $startDate = $request->date('start_date');
        $endDate = $request->date('end_date');

        if ($request->ajax()) {
            $query = $this->service->summaryQuery($startDate, $endDate, $athleteId);

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('athlete', fn($d) => e(optional($d->user)->name ?? '—'))
                ->addColumn('current_belt', fn($d) => e(optional($d->belt)->name ?? '—'))
                ->addColumn('achievements_count', fn($d) => (int)($d->achievements_count ?? 0))
                ->addColumn('last_achievement_at', function ($d) {
                    $val = $d->last_achievement_at ?? null;
                    return $val ? Carbon::parse($val)->format('d/m/Y') : '—';
                })
                ->addColumn('promotions_count', fn($d) => (int)($d->promotions_count ?? 0))
                ->addColumn('last_belt_exam_at', function ($d) {
                    $val = $d->last_belt_exam_at ?? null;
                    return $val ? Carbon::parse($val)->format('d/m/Y') : '—';
                })
                ->addColumn('action', function ($d) use ($startDate, $endDate) {
                    $params = http_build_query(array_filter([
                        'athlete_id' => $d->id,
                        'start_date' => $startDate?->format('Y-m-d'),
                        'end_date' => $endDate?->format('Y-m-d'),
                    ]));
                    $url = route('admin.reports.athlete-progress.pdf') . ($params ? ('?' . $params) : '');
                    return '<a href="' . e($url) . '" target="_blank" class="btn btn-sm btn-outline-danger">'
                        . '<i class="bi bi-file-earmark-pdf me-1"></i> Cetak</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $athletes = $this->service->athletesList();

        return view('admin.reports.athlete-progress.index', [
            'athletes' => $athletes,
            'athleteId' => $athleteId,
            'startDate' => $startDate?->format('Y-m-d'),
            'endDate' => $endDate?->format('Y-m-d'),
        ]);
    }

    public function pdf(AthleteProgressReportRequest $request)
    {
        $athleteId = $request->integer('athlete_id');
        $startDate = $request->date('start_date');
        $endDate = $request->date('end_date');

        if ($athleteId) {
            $detail = $this->service->detailsData($athleteId, $startDate, $endDate);

            $html = view('admin.reports.athlete-progress.pdf', [
                'mode' => 'detail',
                'athlete' => $detail['athlete'],
                'achievements' => $detail['achievements'],
                'progressions' => $detail['progressions'],
                'startDate' => $startDate,
                'endDate' => $endDate,
            ])->render();
            $filename = 'laporan-perkembangan-atlet-' . str($detail['athlete']->user->name)->slug('-') . '.pdf';
        } else {
            $rows = $this->service->summaryQuery($startDate, $endDate, null)->get();
            $html = view('admin.reports.athlete-progress.pdf', [
                'mode' => 'summary',
                'rows' => $rows,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ])->render();
            $filename = 'laporan-perkembangan-atlet-ringkas.pdf';
        }

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
