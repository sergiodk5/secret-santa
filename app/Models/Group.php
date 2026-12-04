<?php

namespace App\Models;

use App\Enums\GroupStatus;
use Database\Factories\GroupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $owner_id
 * @property string $name
 * @property int $budget_amount
 * @property string $budget_currency
 * @property Carbon|null $gift_date
 * @property string $locale
 * @property GroupStatus $status
 * @property Carbon|null $drawn_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read int|null $memberships_count
 * @property-read int|null $ready_memberships_count
 */
#[Fillable(['name', 'budget_amount', 'budget_currency', 'gift_date', 'locale'])]
class Group extends Model
{
    /** @use HasFactory<GroupFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'open',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'budget_amount' => 'integer',
            'gift_date' => 'date',
            'status' => GroupStatus::class,
            'drawn_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return HasMany<Membership, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'memberships')
            ->withPivot('id', 'wishlist_ready_at')
            ->withTimestamps();
    }

    /**
     * @return HasMany<Invitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    /**
     * @return HasMany<Exclusion, $this>
     */
    public function exclusions(): HasMany
    {
        return $this->hasMany(Exclusion::class);
    }

    /**
     * @return HasMany<Assignment, $this>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    public function hasMember(User $user): bool
    {
        return $this->memberships()->whereBelongsTo($user)->exists();
    }

    public function membershipFor(User $user): ?Membership
    {
        return $this->memberships()->whereBelongsTo($user)->first();
    }

    public function isOpen(): bool
    {
        return $this->status === GroupStatus::Open;
    }

    public function isDrawn(): bool
    {
        return $this->status === GroupStatus::Drawn;
    }

    public function isRevealed(): bool
    {
        return $this->status === GroupStatus::Revealed;
    }
}
