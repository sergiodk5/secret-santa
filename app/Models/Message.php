<?php

namespace App\Models;

use App\Enums\MessageSender;
use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $assignment_id
 * @property MessageSender $sender
 * @property string $body
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['sender', 'body'])]
class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sender' => MessageSender::class,
        ];
    }

    /**
     * @return BelongsTo<Assignment, $this>
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * @return array{id: int, body: string, from_me: bool, sent_at: string|null}
     */
    public function toThreadEntry(MessageSender $viewer): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'from_me' => $this->sender === $viewer,
            'sent_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
