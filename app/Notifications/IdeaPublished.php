<?php

namespace App\Notifications;

use App\Models\Idea;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IdeaPublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Idea $idea) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your idea has been created')
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Your idea "'.$this->idea->title.'" was saved successfully.')
            ->action('View your idea', route('ideas.show', $this->idea));
    }

    public function toArray(object $notifiable): array
    {
        return ['idea_id' => $this->idea->id, 'title' => $this->idea->title];
    }
}
