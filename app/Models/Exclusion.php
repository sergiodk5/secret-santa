<?php

namespace App\Models;

use Database\Factories\ExclusionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $group_id
 * @property int $first_membership_id
 * @property int $second_membership_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['first_membership_id', 'second_membership_id'])]
class Exclusion extends Model
{
    /** @use HasFactory<ExclusionFactory> */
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
    public function firstMembership(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'first_membership_id');
    }

    /**
     * @return BelongsTo<Membership, $this>
     */
    public function secondMembership(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'second_membership_id');
    }
}
