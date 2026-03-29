<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(4);
        $startDate = $this->faker->dateTimeBetween('now', '+3 months');

        return [
            'title' => $title,
            'content' => $this->faker->paragraphs(3, true),
            'category_id' => Category::factory(),
            'venue_id' => Venue::factory(),
            'start_date' => $startDate,
            'end_date' => (clone $startDate)->modify('+'.$this->faker->numberBetween(1, 8).' hours'),
            'capacity' => $this->faker->numberBetween(20, 500),
            'status' => $this->faker->randomElement(['pending', 'approved', 'denied', 'cancelled']),
            'reason' => null,
            'user_id' => User::factory(),
            'approved_by' => null,
            'approved_at' => fn (array $attributes) => $attributes['status'] === 'approved' ? now() : null,
            'organization_id' => null,
        ];
    }

    public function approved(): self
    {
        return $this->state(fn () => ['status' => 'approved']);
    }

    public function pending(): self
    {
        return $this->state(fn () => ['status' => 'pending']);
    }

    public function denied(): self
    {
        return $this->state(fn () => ['status' => 'denied']);
    }

    public function featured(): self
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
