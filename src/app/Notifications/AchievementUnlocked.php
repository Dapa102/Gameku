<?php

namespace App\Notifications;

use App\Models\Achievement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AchievementUnlocked extends Notification
{
    use Queueable;

    public function __construct(
        public Achievement $achievement
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => "Pencapaian baru: {$this->achievement->name}! {$this->achievement->description}",
            'achievement_id' => $this->achievement->id,
            'achievement_name' => $this->achievement->name,
        ];
    }
}
