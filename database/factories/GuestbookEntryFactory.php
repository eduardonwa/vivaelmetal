<?php

namespace Database\Factories;

use App\Models\GuestbookEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuestbookEntry>
 */
class GuestbookEntryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'message' => fake()->sentence(),
            'website' => null,
            'is_approved' => false,
            'is_private' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(['is_approved' => true]);
    }

    public function privateMessage(): static
    {
        return $this->state(['is_private' => true]);
    }
}
