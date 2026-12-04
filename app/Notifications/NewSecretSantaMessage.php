<?php

namespace App\Notifications;

use App\Enums\MessageSender;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSecretSantaMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Message $message) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $group = $this->message->assignment->group;

        if ($this->message->sender === MessageSender::Santa) {
            return (new MailMessage)
                ->subject(__('Your Secret Santa has a question'))
                ->line(__('Your Secret Santa in “:group” asked:', ['group' => $group->name]))
                ->line('“'.$this->message->body.'”')
                ->action(__('Answer your Santa'), route('groups.wishlist.show', $group));
        }

        return (new MailMessage)
            ->subject(__('Your giftee answered'))
            ->line(__('The person you are buying for in “:group” wrote:', ['group' => $group->name]))
            ->line('“'.$this->message->body.'”')
            ->action(__('Open your match'), route('groups.match.show', $group));
    }
}
