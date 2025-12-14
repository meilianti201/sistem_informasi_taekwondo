<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AnnouncementPublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Announcement $announcement) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable)
    {
        $title = $this->announcement->title;
        return (new MailMessage)
            ->subject('[Pengumuman] ' . $title)
            ->markdown('mail.announcements.published', [
                'announcement' => $this->announcement,
                'user' => $notifiable,
            ]);
    }
}
