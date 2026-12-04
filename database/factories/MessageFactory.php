<?php

namespace Database\Factories;

use App\Enums\MessageSender;
use App\Models\Assignment;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'assignment_id' => Assignment::factory(),
            'sender' => MessageSender::Santa,
            'body' => fake()->sentence(),
        ];
    }

    public function fromGiftee(): static
    {
        return $this->state(fn (array $attributes) => [
            'sender' => MessageSender::Giftee,
        ]);
    }
}
