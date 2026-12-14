<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use App\Models\PendingQuestion;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class QuestionAnsweredNotification extends Notification
{
    use Queueable;
    private $pending;
    /**
     * Create a new notification instance.
     */
    public function __construct(PendingQuestion $pending)
    {
         $this->pending = $pending;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'Your question has been answered by the administrator',
            'question' => $this->pending->question,
            'answer' => $this->pending->answer,
            'pending_id' => $this->pending->id,
            'type' => 'question_answered'
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
