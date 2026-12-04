<?php

namespace App\Notifications;

use App\Models\Group;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NamesDrawn extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Group $group,
        public bool $isRedraw = false,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Names are drawn in “:group”', ['group' => $this->group->name]))
            ->greeting(__('Ho ho ho!'))
            ->line($this->isRedraw
                ? __('The organizer drew names again in “:group”, so you may have a new person to buy for.', ['group' => $this->group->name])
                : __('Names have been drawn in “:group”. Your match is waiting for you.', ['group' => $this->group->name]))
            ->action(__('Unwrap your match'), route('groups.match.show', $this->group))
            ->line(__('Only you can see who you are buying for. Keep the secret!'));
    }
}
