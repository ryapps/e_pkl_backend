<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(), 
            'name' => 'hummatech'
        ];
    }

    public function outbound(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'outbound',
        ]);
    }

    public function bersama(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'bersama',
        ]);
    }

    public function kitaBisa(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Kita Bisa',
        ]);
    }
}
