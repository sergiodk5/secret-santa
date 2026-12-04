<?php

namespace Database\Factories;

use App\Models\Exclusion;
use App\Models\Group;
use App\Models\Membership;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exclusion>
 */
class ExclusionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'first_membership_id' => fn (array $attributes) => Membership::factory()->create(['group_id' => $attributes['group_id']])->id,
            'second_membership_id' => fn (array $attributes) => Membership::factory()->create(['group_id' => $attributes['group_id']])->id,
        ];
    }
}
