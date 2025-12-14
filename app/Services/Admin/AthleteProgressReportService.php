<?php

namespace App\Services\Admin;

use App\Models\Achievement;
use App\Models\Athlete;
use App\Models\BeltProgression;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AthleteProgressReportService
{
    public function summaryQuery(?\DateTimeInterface $startDate, ?\DateTimeInterface $endDate, ?int $athleteId): Builder
    {
        $athletes = Athlete::query()
            ->with(['user', 'belt'])
            ->when($athleteId, fn($q) => $q->where('athletes.id', $athleteId));

        $athletes->withCount(['achievements as achievements_count' => function ($q) use ($startDate, $endDate) {
            $q->when($startDate, fn($qq) => $qq->whereDate('event_date', '>=', $startDate))
                ->when($endDate, fn($qq) => $qq->whereDate('event_date', '<=', $endDate));
        }]);

        $athletes->withMax(['achievements as last_achievement_at' => function ($q) use ($startDate, $endDate) {
            $q->when($startDate, fn($qq) => $qq->whereDate('event_date', '>=', $startDate))
                ->when($endDate, fn($qq) => $qq->whereDate('event_date', '<=', $endDate));
        }], 'event_date');

        $athletes->withCount(['beltProgressions as promotions_count' => function ($q) use ($startDate, $endDate) {
            $q->when($startDate, fn($qq) => $qq->whereDate('exam_date', '>=', $startDate))
                ->when($endDate, fn($qq) => $qq->whereDate('exam_date', '<=', $endDate));
        }]);

        $athletes->withMax(['beltProgressions as last_belt_exam_at' => function ($q) use ($startDate, $endDate) {
            $q->when($startDate, fn($qq) => $qq->whereDate('exam_date', '>=', $startDate))
                ->when($endDate, fn($qq) => $qq->whereDate('exam_date', '<=', $endDate));
        }], 'exam_date');

        return $athletes;
    }

    public function detailsData(int $athleteId, ?\DateTimeInterface $startDate, ?\DateTimeInterface $endDate): array
    {
        $athlete = Athlete::with(['user', 'belt'])->findOrFail($athleteId);

        $achievements = Achievement::query()
            ->where('athlete_id', $athleteId)
            ->when($startDate, fn($q) => $q->whereDate('event_date', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('event_date', '<=', $endDate))
            ->orderBy('event_date', 'desc')
            ->get();

        $progressions = BeltProgression::query()
            ->with(['fromBelt', 'toBelt', 'approver.user'])
            ->where('athlete_id', $athleteId)
            ->when($startDate, fn($q) => $q->whereDate('exam_date', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('exam_date', '<=', $endDate))
            ->orderBy('exam_date', 'desc')
            ->get();

        return compact('athlete', 'achievements', 'progressions');
    }

    public function athletesList(): Collection
    {
        return Athlete::query()
            ->select('athletes.*')
            ->leftJoin('users', 'users.id', '=', 'athletes.user_id')
            ->with('user')
            ->orderBy('users.name')
            ->get()
            ->map(fn($a) => (object) [
                'id' => $a->id,
                'name' => $a->user?->name ?? 'Tanpa Nama',
            ]);
    }
}
