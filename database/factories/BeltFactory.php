<?php

namespace Database\Factories;

use App\Models\Belt;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Belt> */
class BeltFactory extends Factory
{
    protected $model = Belt::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->colorName(),
            'level_order' => $this->faker->unique()->numberBetween(1, 10),
        ];
    }
}
