<?php

namespace App\Services\Coach;

use App\Models\{Announcement, Coach, Athlete, ParentProfile, User};
use App\Notifications\AnnouncementPublished;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnnouncementService
{
    public function createForCoach(Coach $coach, array $data): Announcement
    {
        return DB::transaction(function () use ($coach, $data) {
            $announcement = Announcement::create([
                'coach_id' => $coach->id,
                'title' => Arr::get($data, 'title'),
                'content' => Arr::get($data, 'content'),
                'published_at' => Arr::get($data, 'publish_now') ? Carbon::now() : null,
            ]);

            $recipients = $this->buildRecipientsForCoach($coach);
            if (! empty($recipients)) {
                $syncData = [];
                foreach ($recipients as $uid) {
                    $syncData[$uid] = ['read_at' => null];
                }
                $announcement->recipients()->syncWithoutDetaching($syncData);
            }

            if ($announcement->published_at) {
                $this->notifyUsers($announcement);
            }

            return $announcement;
        });
    }

    public function update(Announcement $announcement, array $data): Announcement
    {
        return DB::transaction(function () use ($announcement, $data) {
            $wasUnpublished = is_null($announcement->published_at);

            $announcement->fill([
                'title' => Arr::get($data, 'title', $announcement->title),
                'content' => Arr::get($data, 'content', $announcement->content),
            ]);
            if (Arr::get($data, 'publish_now')) {
                $announcement->published_at = Carbon::now();
            }
            $announcement->save();

            $recipients = $this->buildRecipientsForCoach($announcement->coach);
            $syncData = [];
            foreach ($recipients as $uid) {
                $syncData[$uid] = ['read_at' => null];
            }
            $announcement->recipients()->sync($syncData);

            if ($announcement->published_at && $wasUnpublished) {
                $this->notifyUsers($announcement);
            }

            return $announcement;
        });
    }

    public function delete(Announcement $announcement): void
    {
        $announcement->delete();
    }

    protected function buildRecipientsForCoach(Coach $coach): array
    {
        $athletes = Athlete::where('coach_id', $coach->id)->with(['user', 'parents.user'])->get();
        $userIds = [$coach->user_id];

        foreach ($athletes as $athlete) {
            if ($athlete->user) {
                $userIds[] = $athlete->user->id;
            }
            foreach ($athlete->parents as $parent) {
                if ($parent->user) {
                    $userIds[] = $parent->user->id;
                }
            }
        }

        return array_values(array_unique(array_filter($userIds)));
    }

    protected function notifyUsers(Announcement $announcement): void
    {
        $announcement->loadMissing('recipients');
        foreach ($announcement->recipients as $user) {
            /** @var User $user */
            $user->notify(new AnnouncementPublished($announcement));
        }
    }
}
