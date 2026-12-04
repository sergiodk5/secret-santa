<?php

namespace App\Models;

use Database\Factories\MembershipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $group_id
 * @property int $user_id
 * @property Carbon|null $wishlist_ready_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read int|null $wishlist_items_count
 */
#[Fillable(['user_id'])]
class Membership extends Model
{
    /** @use HasFactory<MembershipFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wishlist_ready_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<WishlistItem, $this>
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return HasOne<Assignment, $this>
     */
    public function givingAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class, 'giver_membership_id');
    }

    /**
     * @return HasOne<Assignment, $this>
     */
    public function receivingAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class, 'receiver_membership_id');
    }

    public function isWishlistReady(): bool
    {
        return $this->wishlist_ready_at !== null;
    }
}
