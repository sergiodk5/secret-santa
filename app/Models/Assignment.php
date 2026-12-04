<?php

namespace App\Models;

use Database\Factories\AssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $group_id
 * @property int $giver_membership_id
 * @property int $receiver_membership_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['giver_membership_id', 'receiver_membership_id'])]
class Assignment extends Model
{
    /** @use HasFactory<AssignmentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsTo<Membership, $this>
     */
    public function giver(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'giver_membership_id');
    }

    /**
     * @return BelongsTo<Membership, $this>
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'receiver_membership_id');
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->oldest()->orderBy('id');
    }

    public function isGivenBy(User $user): bool
    {
        return $this->giver()->whereBelongsTo($user)->exists();
    }

    public function isReceivedBy(User $user): bool
    {
        return $this->receiver()->whereBelongsTo($user)->exists();
    }
}
