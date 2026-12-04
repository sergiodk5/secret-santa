<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\Group;
use App\Models\Membership;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Group::factory()->drawn(),
            'giver_membership_id' => fn (array $attributes) => Membership::factory()->create(['group_id' => $attributes['group_id']])->id,
            'receiver_membership_id' => fn (array $attributes) => Membership::factory()->create(['group_id' => $attributes['group_id']])->id,
        ];
    }
}
