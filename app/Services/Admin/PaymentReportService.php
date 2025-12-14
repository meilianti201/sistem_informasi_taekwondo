<?php

namespace App\Services\Admin;

use App\Models\AthleteDue;
use Illuminate\Database\Eloquent\Builder;

class PaymentReportService
{
    public function queryByPeriod(int $year, int $month): Builder
    {
        return AthleteDue::query()
            ->with(['athlete.user'])
            ->withSum('payments as total_paid', 'paid_amount')
            ->withMax('payments as last_paid_at', 'paid_at')
            ->where('year', $year)
            ->where('month', $month);
    }
}
