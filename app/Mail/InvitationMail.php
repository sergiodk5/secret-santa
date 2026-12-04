<?php

namespace App\Mail;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Number;

class InvitationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Invitation $invitation,
        public string $token,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __(':name invited you to their Secret Santa', ['name' => $this->invitation->inviter->name]),
        );
    }

    public function content(): Content
    {
        $group = $this->invitation->group;

        return new Content(
            markdown: 'mail.invitation',
            with: [
                'inviterName' => $this->invitation->inviter->name,
                'groupName' => $group->name,
                'budget' => Number::currency($group->budget_amount / 100, $group->budget_currency, app()->getLocale()),
                'giftDate' => $group->gift_date?->isoFormat('D MMMM'),
                'acceptUrl' => route('invitations.show', $this->token),
                'expiresOn' => $this->invitation->expires_at->isoFormat('D MMMM'),
            ],
        );
    }
}
