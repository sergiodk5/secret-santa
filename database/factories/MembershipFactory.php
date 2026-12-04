<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Membership>
 */
class MembershipFactory extends Factory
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
            'user_id' => User::factory(),
        ];
    }

    public function wishlistReady(): static
    {
        return $this->state(fn (array $attributes) => [
            'wishlist_ready_at' => now(),
        ]);
    }
}
