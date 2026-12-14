<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use App\Models\PendingQuestion;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPendingQuestionNotification extends Notification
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

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => 'New pending question from ' .
                         $this->pending->student->name,
            'question' => $this->pending->question,
            'pending_id' => $this->pending->id,
            'type' => 'new_pending'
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
