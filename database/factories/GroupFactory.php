<?php

namespace Database\Factories;

use App\Enums\GroupStatus;
use App\Models\Group;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_id' => User::factory(),
            'name' => fake()->words(2, true),
            'budget_amount' => 3000,
            'budget_currency' => 'EUR',
            'gift_date' => now()->addWeeks(3)->toDateString(),
            'locale' => 'en',
            'status' => GroupStatus::Open,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Group $group): void {
            $group->memberships()->firstOrCreate(['user_id' => $group->owner_id]);
        });
    }

    public function withMembers(int $count): static
    {
        return $this->afterCreating(function (Group $group) use ($count): void {
            Membership::factory()->count($count)->for($group)->create();
        });
    }

    public function drawn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => GroupStatus::Drawn,
            'drawn_at' => now(),
        ]);
    }

    public function revealed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => GroupStatus::Revealed,
            'drawn_at' => now()->subDay(),
        ]);
    }
}
