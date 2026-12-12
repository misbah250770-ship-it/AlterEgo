<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AlterEgoNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $kind,
        public string $titleId,
        public string $titleEn,
        public string $messageId,
        public string $messageEn,
        public ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kind' => $this->kind,
            'title_id' => $this->titleId,
            'title_en' => $this->titleEn,
            'message_id' => $this->messageId,
            'message_en' => $this->messageEn,
            'url' => $this->url,
        ];
    }
}
