<?php

namespace Database\Factories;

use App\Models\Membership;
use App\Models\WishlistItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WishlistItem>
 */
class WishlistItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'membership_id' => Membership::factory(),
            'title' => fake()->words(3, true),
            'url' => fake()->optional()->url(),
            'note' => fake()->optional()->sentence(),
            'position' => 0,
        ];
    }
}
